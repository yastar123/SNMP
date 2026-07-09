<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\BandwidthHistory;
use App\Services\SnmpPoller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        app(SnmpPoller::class)->pollAll(1);

        $totalAp    = AccessPoint::count();
        $onlineAp   = AccessPoint::where('last_status', 'up')->count();
        $offlineAp  = AccessPoint::where('last_status', 'down')->count();
        $unknownAp  = AccessPoint::where('last_status', 'unknown')->count();
        $totalClients = AccessPoint::where('last_status', 'up')->sum('last_client_count');

        $hasBandwidthHistory = BandwidthHistory::whereDate('recorded_at', today())->exists();

        // Total bandwidth hari ini (in bytes from history)
        $todayBw = BandwidthHistory::whereDate('recorded_at', today())
            ->selectRaw('SUM(in_octets) as total_in, SUM(out_octets) as total_out')
            ->first();

        $todayInGb   = $todayBw ? round($todayBw->total_in  / 1073741824, 2) : 0;
        $todayOutGb  = $todayBw ? round($todayBw->total_out / 1073741824, 2) : 0;

        // Total bandwidth minggu ini
        $weekBw = BandwidthHistory::whereBetween('recorded_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->selectRaw('SUM(in_octets) as total_in, SUM(out_octets) as total_out')
            ->first();
        $weekInGb  = $weekBw ? round($weekBw->total_in  / 1073741824, 2) : 0;
        $weekOutGb = $weekBw ? round($weekBw->total_out / 1073741824, 2) : 0;

        // Total bandwidth bulan ini
        $monthBw = BandwidthHistory::whereMonth('recorded_at', now()->month)
            ->whereYear('recorded_at', now()->year)
            ->selectRaw('SUM(in_octets) as total_in, SUM(out_octets) as total_out')
            ->first();
        $monthInGb  = $monthBw ? round($monthBw->total_in  / 1073741824, 2) : 0;
        $monthOutGb = $monthBw ? round($monthBw->total_out / 1073741824, 2) : 0;

        $accessPoints = AccessPoint::orderBy('name')->get();

        // Chart data: bandwidth per jam hari ini
        $chartData = BandwidthHistory::whereDate('recorded_at', today())
            ->selectRaw('HOUR(recorded_at) as hour, SUM(in_bps) as in_bps, SUM(out_bps) as out_bps')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Status summary chart (untuk pie/donut)
        $statusData = [
            'online'  => $onlineAp,
            'offline' => $offlineAp,
            'unknown' => $unknownAp,
        ];

        return view('dashboard.index', compact(
            'totalAp', 'onlineAp', 'offlineAp', 'unknownAp', 'totalClients',
            'todayInGb', 'todayOutGb', 'weekInGb', 'weekOutGb', 'monthInGb', 'monthOutGb',
            'accessPoints', 'chartData', 'statusData', 'hasBandwidthHistory'
        ));
    }

    public function apiStatus()
    {
        app(SnmpPoller::class)->pollAll(1);

        $aps = AccessPoint::select('id', 'name', 'ip_address', 'location', 'last_status',
                'last_client_count', 'last_in_bps', 'last_out_bps', 'last_checked_at')
            ->orderBy('name')
            ->get()
            ->map(function ($ap) {
                return [
                    'id'            => $ap->id,
                    'name'          => $ap->name,
                    'ip_address'    => $ap->ip_address,
                    'location'      => $ap->location,
                    'status'        => $ap->last_status,
                    'status_label'  => $ap->getStatusLabel(),
                    'client_count'  => $ap->last_client_count ?? 0,
                    'in_bps'        => AccessPoint::formatBps($ap->last_in_bps ?? 0),
                    'out_bps'       => AccessPoint::formatBps($ap->last_out_bps ?? 0),
                    'last_checked'  => $ap->last_checked_at?->diffForHumans() ?? 'Belum pernah',
                ];
            });

        $summary = [
            'total'   => AccessPoint::count(),
            'online'  => AccessPoint::where('last_status', 'up')->count(),
            'offline' => AccessPoint::where('last_status', 'down')->count(),
            'clients' => AccessPoint::where('last_status', 'up')->sum('last_client_count'),
        ];

        return response()->json(['aps' => $aps, 'summary' => $summary]);
    }
}
