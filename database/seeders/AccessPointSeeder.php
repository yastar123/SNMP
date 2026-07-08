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

        // Data AP real dari jaringan CWE (semua Unifi kecuali disebutkan lain)
        $aps = [
            // ── Lantai 1 ─────────────────────────────────────────────
            [
                'name'     => 'AP-Receptionist-L1',
                'ip_address' => '10.0.1.67',
                'location' => 'Resepsionist Lantai 1',
            ],
            // ── Lantai 2 ─────────────────────────────────────────────
            [
                'name'     => 'AP-Acara-L2',
                'ip_address' => '10.0.1.81',
                'location' => 'Area Acara Lantai 2',
            ],
            // ── Lantai 3 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L3-1',
                'ip_address' => '10.0.1.66',
                'location' => 'Lantai 3 - Area 1',
            ],
            [
                'name'     => 'AP-L3-3',
                'ip_address' => '10.0.3.188',
                'location' => 'Lantai 3 - Area 3',
            ],
            // ── Lantai 4 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L4-1',
                'ip_address' => '10.0.1.16',
                'location' => 'Lantai 4 - Area 1',
            ],
            [
                'name'     => 'AP-L4-2',
                'ip_address' => '10.0.1.15',
                'location' => 'Lantai 4 - Area 2',
            ],
            [
                'name'     => 'AP-L4-3',
                'ip_address' => '10.0.1.24',
                'location' => 'Lantai 4 - Area 3',
            ],
            // ── Lantai 5 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L5-1',
                'ip_address' => '10.0.2.147',
                'location' => 'Lantai 5 - Area 1',
            ],
            [
                'name'     => 'AP-L5-2',
                'ip_address' => '10.0.1.23',
                'location' => 'Lantai 5 - Area 2',
            ],
            [
                'name'     => 'AP-L5-3',
                'ip_address' => '10.0.1.22',
                'location' => 'Lantai 5 - Area 3',
            ],
            [
                'name'     => 'AP-R-Rapat-L5',
                'ip_address' => '10.0.1.250',
                'location' => 'Ruang Rapat Lantai 5',
            ],
            [
                'name'     => 'AP-Dosen-L5',
                'ip_address' => '10.0.2.232',
                'location' => 'Ruang Dosen Lantai 5',
            ],
            // ── Lantai 6 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L6-1',
                'ip_address' => '10.0.1.17',
                'location' => 'Lantai 6 - Area 1',
            ],
            // ── Lantai 7 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L7-1',
                'ip_address' => '10.0.1.48',
                'location' => 'Lantai 7 - Area 1',
            ],
            [
                'name'     => 'AP-L7-2',
                'ip_address' => '10.0.1.40',
                'location' => 'Lantai 7 - Area 2',
            ],
            [
                'name'     => 'AP-L7-3',
                'ip_address' => '10.0.1.74',
                'location' => 'Lantai 7 - Area 3',
            ],
            // ── Lantai 8 ─────────────────────────────────────────────
            [
                'name'     => 'AP-L8-1',
                'ip_address' => '10.0.1.14',
                'location' => 'Lantai 8 - Area 1',
            ],
            [
                'name'     => 'AP-L8-3',
                'ip_address' => '10.0.1.9',
                'location' => 'Lantai 8 - Area 3',
            ],
            // ── Area Lain ─────────────────────────────────────────────
            [
                'name'     => 'AP-Acara-1',
                'ip_address' => '10.0.1.20',
                'location' => 'Area Acara 1',
            ],
            [
                'name'     => 'AP-Kantin',
                'ip_address' => '10.0.1.231',
                'location' => 'Kantin',
            ],
            [
                'name'     => 'AP-Workshop',
                'ip_address' => '10.0.1.109',
                'location' => 'Workshop',
            ],
            [
                'name'     => 'AP-Yayasan',
                'ip_address' => '10.0.1.42',
                'location' => 'Yayasan',
            ],
            [
                'name'     => 'AP-Server-Gedung',
                'ip_address' => '10.0.3.93',
                'location' => 'Server Gedung 1',
            ],
            [
                'name'     => 'AP-GA',
                'ip_address' => '192.168.0.52',
                'location' => 'General Affairs (GA)',
            ],
            [
                'name'     => 'AP-Direktur',
                'ip_address' => '192.168.0.240',
                'location' => 'Ruang Direktur',
            ],
        ];

        foreach ($aps as $apData) {
            $apData['snmp_community']  = 'public';
            $apData['snmp_version']    = '2c';
            $apData['snmp_port']       = 161;
            $apData['is_active']       = true;
            $apData['last_status']     = 'unknown';
            $apData['last_in_bps']     = 0;
            $apData['last_out_bps']    = 0;
            $apData['last_client_count'] = 0;
            $apData['last_in_octets']  = null;
            $apData['last_out_octets'] = null;
            $apData['created_by']      = $superAdmin?->id;
            $apData['last_checked_at'] = null;

            AccessPoint::updateOrCreate(
                ['ip_address' => $apData['ip_address']],
                $apData
            );
        }
    }
}
