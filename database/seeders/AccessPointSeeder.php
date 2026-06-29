<?php

namespace Database\Seeders;

use App\Models\AccessPoint;
use App\Models\BandwidthHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccessPointSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::where('username', 'super_admin')->first();

        $aps = [
            [
                'name'           => 'AP-Lobby',
                'ip_address'     => '192.168.1.10',
                'location'       => 'Lobby Utama',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'up',
                'last_in_bps'    => rand(2000000, 10000000),
                'last_out_bps'   => rand(500000, 3000000),
                'last_client_count' => rand(12, 30),
                'last_in_octets'    => rand(100000000, 999999999),
                'last_out_octets'   => rand(30000000, 300000000),
            ],
            [
                'name'           => 'AP-Ruang-A',
                'ip_address'     => '192.168.1.11',
                'location'       => 'Ruang Kelas A',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'up',
                'last_in_bps'    => rand(1000000, 8000000),
                'last_out_bps'   => rand(300000, 2000000),
                'last_client_count' => rand(8, 25),
                'last_in_octets'    => rand(50000000, 500000000),
                'last_out_octets'   => rand(15000000, 150000000),
            ],
            [
                'name'           => 'AP-Kantin',
                'ip_address'     => '192.168.1.12',
                'location'       => 'Kantin',
                'snmp_community' => 'secure',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'down',
                'last_in_bps'    => 0,
                'last_out_bps'   => 0,
                'last_client_count' => 0,
                'last_in_octets'    => 0,
                'last_out_octets'   => 0,
            ],
            [
                'name'           => 'AP-Aula',
                'ip_address'     => '192.168.1.13',
                'location'       => 'Aula Serbaguna',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'up',
                'last_in_bps'    => rand(5000000, 20000000),
                'last_out_bps'   => rand(1000000, 5000000),
                'last_client_count' => rand(20, 60),
                'last_in_octets'    => rand(200000000, 999999999),
                'last_out_octets'   => rand(50000000, 400000000),
            ],
            [
                'name'           => 'AP-Parkir',
                'ip_address'     => '192.168.1.14',
                'location'       => 'Area Parkir',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'up',
                'last_in_bps'    => rand(200000, 2000000),
                'last_out_bps'   => rand(50000, 500000),
                'last_client_count' => rand(2, 10),
                'last_in_octets'    => rand(10000000, 100000000),
                'last_out_octets'   => rand(3000000, 30000000),
            ],
            [
                'name'           => 'AP-Lab-Komputer',
                'ip_address'     => '192.168.1.15',
                'location'       => 'Laboratorium Komputer',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => true,
                'last_status'    => 'up',
                'last_in_bps'    => rand(8000000, 30000000),
                'last_out_bps'   => rand(2000000, 8000000),
                'last_client_count' => rand(25, 50),
                'last_in_octets'    => rand(300000000, 999999999),
                'last_out_octets'   => rand(80000000, 500000000),
            ],
            [
                'name'           => 'AP-Perpustakaan',
                'ip_address'     => '192.168.1.16',
                'location'       => 'Perpustakaan Lantai 2',
                'snmp_community' => 'public',
                'snmp_version'   => '2c',
                'snmp_port'      => 161,
                'is_active'      => false,
                'last_status'    => 'unknown',
                'last_in_bps'    => 0,
                'last_out_bps'   => 0,
                'last_client_count' => 0,
                'last_in_octets'    => 0,
                'last_out_octets'   => 0,
            ],
        ];

        foreach ($aps as $apData) {
            $apData['created_by']     = $superAdmin?->id;
            $apData['last_checked_at'] = now()->subMinutes(rand(1, 10));

            $ap = AccessPoint::updateOrCreate(
                ['ip_address' => $apData['ip_address']],
                $apData
            );

            // Seed some bandwidth history for the last 24 hours
            $this->seedHistory($ap);
        }
    }

    private function seedHistory(AccessPoint $ap): void
    {
        if ($ap->last_status === 'down') {
            // Only a few down records
            for ($i = 0; $i < 5; $i++) {
                BandwidthHistory::create([
                    'access_point_id' => $ap->id,
                    'in_octets'       => 0,
                    'out_octets'      => 0,
                    'in_bps'          => 0,
                    'out_bps'         => 0,
                    'status'          => 'down',
                    'client_count'    => 0,
                    'recorded_at'     => now()->subMinutes($i * 5),
                ]);
            }
            return;
        }

        if ($ap->last_status === 'unknown') return;

        $inOctets  = rand(50000000, 200000000);
        $outOctets = rand(15000000, 60000000);

        // 24 hours of data, every 5 minutes = 288 records
        for ($i = 287; $i >= 0; $i--) {
            $recordedAt = now()->subMinutes($i * 5);
            $hour       = (int)$recordedAt->format('H');
            $mult       = ($hour >= 7 && $hour <= 21) ? 1.0 : 0.15;

            $inIncrement  = (int)(rand(100000, 600000) * $mult);
            $outIncrement = (int)(rand(30000, 180000)  * $mult);
            $inOctets    += $inIncrement;
            $outOctets   += $outIncrement;

            $inBps  = ($inIncrement  * 8) / 300; // per 300 seconds
            $outBps = ($outIncrement * 8) / 300;

            BandwidthHistory::create([
                'access_point_id' => $ap->id,
                'in_octets'       => $inOctets,
                'out_octets'      => $outOctets,
                'in_bps'          => $inBps,
                'out_bps'         => $outBps,
                'status'          => 'up',
                'client_count'    => (int)(rand(5, 50) * $mult),
                'recorded_at'     => $recordedAt,
            ]);
        }
    }
}
