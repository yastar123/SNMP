<?php

namespace App\Services;

use App\Models\AccessPoint;
use App\Models\BandwidthHistory;
use Illuminate\Support\Facades\Log;

class SnmpPoller
{
    /**
     * Poll all active access points.
     */
    public function pollAll(): void
    {
        $aps = AccessPoint::where('is_active', true)->get();
        foreach ($aps as $ap) {
            try {
                $this->pollDevice($ap);
            } catch (\Exception $e) {
                Log::warning("SNMP poll failed for AP {$ap->name} ({$ap->ip_address}): " . $e->getMessage());
            }
        }
    }

    /**
     * Poll a single access point via SNMP (using snmpget if available, else simulate).
     */
    public function pollDevice(AccessPoint $ap): void
    {
        $now = now();

        if ($this->snmpAvailable()) {
            $status    = $this->snmpGetIfStatus($ap);
            $inOctets  = $this->snmpGetCounter($ap, $ap->oid_in_octets);
            $outOctets = $this->snmpGetCounter($ap, $ap->oid_out_octets);
            $clients   = $ap->oid_client_count ? $this->snmpGetCounter($ap, $ap->oid_client_count) : null;
        } else {
            // Simulation mode: generate realistic-looking data for demo
            [$status, $inOctets, $outOctets, $clients] = $this->simulatePoll($ap);
        }

        // Calculate BPS from octet counters
        $interval = 60; // seconds between polls
        $inBps = $outBps = 0;

        if ($ap->last_in_octets !== null && $status === 'up') {
            $inDiff  = $this->counterDiff($inOctets,  $ap->last_in_octets);
            $outDiff = $this->counterDiff($outOctets, $ap->last_out_octets);
            $inBps   = max(0, ($inDiff  * 8) / $interval);
            $outBps  = max(0, ($outDiff * 8) / $interval);
        }

        // Update AP last status
        $ap->update([
            'last_status'       => $status,
            'last_in_octets'    => $inOctets,
            'last_out_octets'   => $outOctets,
            'last_client_count' => $clients,
            'last_in_bps'       => $inBps,
            'last_out_bps'      => $outBps,
            'last_checked_at'   => $now,
        ]);

        // Store history
        BandwidthHistory::create([
            'access_point_id' => $ap->id,
            'in_octets'       => $inOctets ?? 0,
            'out_octets'      => $outOctets ?? 0,
            'in_bps'          => $inBps,
            'out_bps'         => $outBps,
            'status'          => $status,
            'client_count'    => $clients ?? 0,
            'recorded_at'     => $now,
        ]);
    }

    private function snmpAvailable(): bool
    {
        return function_exists('snmpget');
    }

    private function snmpGetIfStatus(AccessPoint $ap): string
    {
        try {
            $result = snmpget($ap->ip_address, $ap->snmp_community, $ap->oid_if_status, 1000000, 1);
            // ifOperStatus: 1 = up, 2 = down
            return str_contains($result, 'INTEGER: 1') ? 'up' : 'down';
        } catch (\Exception $e) {
            return 'down';
        }
    }

    private function snmpGetCounter(AccessPoint $ap, string $oid): int
    {
        try {
            $result = snmpget($ap->ip_address, $ap->snmp_community, $oid, 1000000, 1);
            preg_match('/\d+/', $result, $m);
            return (int) ($m[0] ?? 0);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function counterDiff(int $current, int $previous): int
    {
        // Handle 32-bit counter wrap
        if ($current < $previous) {
            return (4294967295 - $previous) + $current;
        }
        return $current - $previous;
    }

    private function simulatePoll(AccessPoint $ap): array
    {
        // Simulate: 80% chance online, fixed offline APs stay offline for demo
        $hour = now()->hour;
        $seed = crc32($ap->ip_address . date('Y-m-d-H'));

        // Some IPs simulate as offline for demo variety
        $forceOffline = in_array($ap->ip_address, ['192.168.1.12']); // AP-Kantin as offline demo

        if ($forceOffline) {
            return ['down', 0, 0, 0];
        }

        // Simulate traffic pattern: higher in day hours
        $trafficMultiplier = ($hour >= 7 && $hour <= 21) ? 1.0 : 0.2;
        $baseIn  = (abs($seed) % 50_000_000) + 10_000_000;
        $baseOut = (abs($seed >> 8) % 10_000_000) + 2_000_000;

        $prevIn  = $ap->last_in_octets ?? $baseIn;
        $prevOut = $ap->last_out_octets ?? $baseOut;

        $increment = (int)(rand(500_000, 5_000_000) * $trafficMultiplier);
        $inOctets  = $prevIn  + $increment;
        $outOctets = $prevOut + (int)($increment * 0.3);

        $clients = (int)(rand(5, 40) * $trafficMultiplier);

        return ['up', $inOctets, $outOctets, $clients];
    }
}
