<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BandwidthHistory extends Model
{
    public $timestamps = false;

    protected $table = 'bandwidth_history';

    protected $fillable = [
        'access_point_id', 'in_octets', 'out_octets',
        'in_bps', 'out_bps', 'status', 'client_count', 'recorded_at',
    ];

    protected $casts = [
        'recorded_at' => 'datetime',
        'in_bps'      => 'double',
        'out_bps'     => 'double',
    ];

    public function accessPoint()
    {
        return $this->belongsTo(AccessPoint::class);
    }
}
