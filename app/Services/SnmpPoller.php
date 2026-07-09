<?php

namespace App\Services;

use App\Models\AccessPoint;
use App\Models\BandwidthHistory;
use Illuminate\Support\Facades\Log;

use function app;

class SnmpPoller
{
    /**
     * Poll all active access points.
     */
    public function pollAll(int $maxAgeMinutes = 1): void
    {
        $this->ensureVpnConnection();

        $aps = AccessPoint::where('is_active', true)->get();
        foreach ($aps as $ap) {
            if (! $this->shouldPollDevice($ap, $maxAgeMinutes)) {
                continue;
            }

            try {
                $this->pollDevice($ap);
            } catch (\Exception $e) {
                Log::warning("SNMP poll failed for AP {$ap->name} ({$ap->ip_address}): " . $e->getMessage());
            }
        }
    }

    public function shouldPollDevice(AccessPoint $ap, int $maxAgeMinutes = 1): bool
    {
        if ($ap->last_checked_at === null) {
            return true;
        }

        return $ap->last_checked_at->lt(now()->subMinutes($maxAgeMinutes));
    }

    /**
     * Poll a single access point via SNMP (using snmpget if available, else simulate).
     */
    public function pollDevice(AccessPoint $ap): void
    {
        $now = now();

        $liveData = $this->collectLiveData($ap);
        if ($liveData === null) {
            Log::warning("Skipping live poll for AP {$ap->name} ({$ap->ip_address}): no real SNMP data retrieved. Check VPN reachability and SNMP service.");
            return;
        }

        [$status, $inOctets, $outOctets, $clients] = $liveData;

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

    private function ensureVpnConnection(): void
    {
        try {
            app(VpnConnector::class)->ensureVpnConnection(PHP_OS_FAMILY);
        } catch (\Throwable $e) {
            Log::warning('VPN connection skipped: ' . $e->getMessage());
        }
    }

    private function collectLiveData(AccessPoint $ap): ?array
    {
        if (! $this->snmpAvailable()) {
            return null;
        }

        if (! $this->canReachHost($ap->ip_address, (int) ($ap->snmp_port ?? 161))) {
            return null;
        }

        $statusOid = $this->resolveConfiguredOid($ap, 'oid_if_status', $this->resolveDefaultOid('oid_if_status'));
        $inOid     = $this->resolveConfiguredOid($ap, 'oid_in_octets', $this->resolveDefaultOid('oid_in_octets'));
        $outOid    = $this->resolveConfiguredOid($ap, 'oid_out_octets', $this->resolveDefaultOid('oid_out_octets'));
        $clientOid = $this->resolveConfiguredOid($ap, 'oid_client_count');

        $status    = $this->snmpGetIfStatus($ap, $statusOid);
        $inOctets  = $this->snmpGetCounter($ap, $inOid);
        $outOctets = $this->snmpGetCounter($ap, $outOid);
        $clients   = $clientOid !== '' ? $this->snmpGetCounter($ap, $clientOid) : null;

        if ($status === 'unknown' && $inOctets === 0 && $outOctets === 0 && ($clients === null || $clients === 0)) {
            return null;
        }

        return [$status, $inOctets, $outOctets, $clients];
    }

    private function snmpAvailable(): bool
    {
        return function_exists('snmpget') || $this->commandExists('snmpget');
    }

    private function snmpGetIfStatus(AccessPoint $ap, ?string $oid = null): string
    {
        try {
            $result = $this->runSnmpCommand($ap, $oid ?? $this->resolveConfiguredOid($ap, 'oid_if_status', $this->resolveDefaultOid('oid_if_status')));
            if ($result === '') {
                return 'unknown';
            }

            return $this->normalizeStatusValue($result);
        } catch (\Exception $e) {
            return 'unknown';
        }
    }

    private function snmpGetCounter(AccessPoint $ap, string $oid): int
    {
        try {
            $result = $this->runSnmpCommand($ap, $oid);
            preg_match('/\d+/', $result, $m);
            return (int) ($m[0] ?? 0);
        } catch (\Exception $e) {
            return 0;
        }
    }

    private function runSnmpCommand(AccessPoint $ap, string $oid): string
    {
        if (function_exists('snmpget')) {
            return snmpget($ap->ip_address, $ap->snmp_community, $oid, 1000000, 1);
        }

        $backend = $this->resolveSnmpBackend();
        if ($backend === 'python') {
            $command = $this->buildPythonSnmpCommand($ap, $oid);
            if ($command !== null) {
                $output = [];
                exec($command, $output, $exitCode);
                return $exitCode === 0 ? implode("\n", $output) : '';
            }
        }

        $command = $this->buildSnmpCommand($ap, $oid);
        if ($command === null) {
            return '';
        }

        $output = [];
        exec($command, $output, $exitCode);

        return $exitCode === 0 ? implode("\n", $output) : '';
    }

    private function canReachHost(string $host, int $port = 161): bool
    {
        $connection = @fsockopen($host, $port, $errno, $errstr, 2);
        if ($connection) {
            fclose($connection);
            return true;
        }

        return false;
    }

    private function buildSnmpCommand(AccessPoint $ap, string $oid): ?string
    {
        if (! $this->commandExists('snmpget')) {
            return null;
        }

        $version = $ap->snmp_version === '3' ? '3' : '2c';
        $community = escapeshellarg($ap->snmp_community ?? 'public');
        $host = escapeshellarg($ap->ip_address);
        $oidArg = escapeshellarg($oid);
        $port = (int) ($ap->snmp_port ?? 161);

        return "snmpget -v {$version} -c {$community} -t 2 -r 1 -p {$port} {$host} {$oidArg}";
    }

    private function buildPythonSnmpCommand(AccessPoint $ap, string $oid): ?string
    {
        if (! $this->commandExists('py')) {
            return null;
        }

        $host = escapeshellarg($ap->ip_address);
        $community = escapeshellarg($ap->snmp_community ?? 'public');
        $oidArg = escapeshellarg($oid);
        $port = (int) ($ap->snmp_port ?? 161);

        return "py -3 -c \"import sys; from pysnmp.hlapi import SnmpEngine, CommunityData, UdpTransportTarget, ContextData, ObjectType, ObjectIdentity, getCmd; errorIndication, errorStatus, errorIndex, varBinds = next(getCmd(SnmpEngine(), CommunityData({$community}), UdpTransportTarget(($host, {$port}), timeout=2, retries=0), ContextData(), ObjectType(ObjectIdentity({$oidArg})))); print(errorIndication if errorIndication else varBinds)\"";
    }

    public function resolveSnmpBackend(): string
    {
        if ($this->commandExists('py')) {
            return 'python';
        }

        return 'cli';
    }

    private function commandExists(string $command): bool
    {
        $output = [];
        $cmd = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN'
            ? "where {$command} 2>nul"
            : "command -v {$command} 2>/dev/null";

        exec($cmd, $output, $exitCode);

        return $exitCode === 0;
    }

    public function resolveDefaultOid(string $field): string
    {
        return match ($field) {
            'oid_in_octets'  => '1.3.6.1.2.1.2.2.1.10.12',
            'oid_out_octets' => '1.3.6.1.2.1.2.2.1.16.12',
            'oid_if_status'  => '1.3.6.1.2.1.2.2.1.8.12',
            default          => '',
        };
    }

    public function normalizeStatusValue(string $value): string
    {
        $value = trim($value);
        if ($value === '') {
            return 'unknown';
        }

        if (preg_match('/\b(?:1|up|true)\b/i', $value)) {
            return 'up';
        }

        if (preg_match('/\b(?:2|down|false)\b/i', $value)) {
            return 'down';
        }

        return 'unknown';
    }

    private function resolveConfiguredOid(AccessPoint $ap, string $field, ?string $fallback = null): string
    {
        $value = trim((string) ($ap->{$field} ?? ''));
        if ($value !== '') {
            return $value;
        }

        return $fallback ?? '';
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
