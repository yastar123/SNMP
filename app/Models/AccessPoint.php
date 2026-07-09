<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessPoint extends Model
{
    protected $fillable = [
        'name', 'ip_address', 'location', 'snmp_community', 'snmp_version',
        'snmp_port', 'oid_in_octets', 'oid_out_octets', 'oid_if_status',
        'oid_client_count', 'oid_system_name', 'oid_system_uptime', 'oid_system_description', 'is_active', 'last_status', 'last_in_octets',
        'last_out_octets', 'last_client_count', 'last_in_bps', 'last_out_bps',
        'last_checked_at', 'created_by',
    ];

    protected $casts = [
        'is_active'       => 'boolean',
        'last_checked_at' => 'datetime',
        'last_in_bps'     => 'double',
        'last_out_bps'    => 'double',
    ];

    public function bandwidthHistory()
    {
        return $this->hasMany(BandwidthHistory::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isUp(): bool
    {
        return $this->last_status === 'up';
    }

    public function isDown(): bool
    {
        return $this->last_status === 'down';
    }

    public function getStatusBadgeClass(): string
    {
        return match($this->last_status) {
            'up'    => 'badge-success',
            'down'  => 'badge-danger',
            default => 'badge-secondary',
        };
    }

    public function getStatusLabel(): string
    {
        return match($this->last_status) {
            'up'    => 'Online',
            'down'  => 'Offline',
            default => 'Unknown',
        };
    }

    public function getTodayBandwidthGb(): float
    {
        $bytes = $this->bandwidthHistory()
            ->whereDate('recorded_at', today())
            ->sum('in_octets');
        return round($bytes / 1073741824, 2);
    }

    public static function formatBps(float $bps): string
    {
        if ($bps >= 1_000_000) return number_format($bps / 1_000_000, 2) . ' Mbps';
        if ($bps >= 1_000)     return number_format($bps / 1_000, 1)     . ' Kbps';
        return number_format($bps, 0) . ' bps';
    }
}
