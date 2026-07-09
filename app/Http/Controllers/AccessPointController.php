<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\ActivityLog;
use App\Models\BandwidthHistory;
use App\Services\SnmpPoller;
use Illuminate\Http\Request;

class AccessPointController extends Controller
{
    public function index(Request $request)
    {
        $query = AccessPoint::with('creator');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('name', 'like', "%$q%")
                   ->orWhere('ip_address', 'like', "%$q%")
                   ->orWhere('location', 'like', "%$q%");
            });
        }
        if ($request->filled('status')) {
            if ($request->status === 'active') $query->where('is_active', true);
            elseif ($request->status === 'inactive') $query->where('is_active', false);
        }

        $accessPoints = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('access-points.index', compact('accessPoints'));
    }

    public function create()
    {
        return view('access-points.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100',
            'ip_address'     => 'required|ip',
            'location'       => 'nullable|string|max:150',
            'snmp_community' => 'required|string|max:100',
            'snmp_version'   => 'required|in:1,2c,3',
            'snmp_port'      => 'required|integer|min:1|max:65535',
            'oid_in_octets'  => 'nullable|string|max:100',
            'oid_out_octets' => 'nullable|string|max:100',
            'oid_if_status'  => 'nullable|string|max:100',
            'oid_client_count' => 'nullable|string|max:100',
            'is_active'      => 'boolean',
        ]);

        $validated['created_by'] = auth()->id();
        $validated['is_active']  = $request->boolean('is_active', true);

        $ap = AccessPoint::create($validated);
        ActivityLog::record('AP_CREATED', "Access Point '{$ap->name}' ({$ap->ip_address}) ditambahkan");

        return redirect()->route('access-points.index')
            ->with('success', "Access Point '{$ap->name}' berhasil ditambahkan.");
    }

    public function show(AccessPoint $accessPoint)
    {
        $history = BandwidthHistory::where('access_point_id', $accessPoint->id)
            ->orderByDesc('recorded_at')
            ->limit(50)
            ->get();

        $chartHourly = BandwidthHistory::where('access_point_id', $accessPoint->id)
            ->whereDate('recorded_at', today())
            ->selectRaw('HOUR(recorded_at) as hour, AVG(in_bps) as in_bps, AVG(out_bps) as out_bps')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('access-points.show', compact('accessPoint', 'history', 'chartHourly'));
    }

    public function edit(AccessPoint $accessPoint)
    {
        return view('access-points.edit', compact('accessPoint'));
    }

    public function update(Request $request, AccessPoint $accessPoint)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:100',
            'ip_address'     => 'required|ip',
            'location'       => 'nullable|string|max:150',
            'snmp_community' => 'required|string|max:100',
            'snmp_version'   => 'required|in:1,2c,3',
            'snmp_port'      => 'required|integer|min:1|max:65535',
            'oid_in_octets'  => 'nullable|string|max:100',
            'oid_out_octets' => 'nullable|string|max:100',
            'oid_if_status'  => 'nullable|string|max:100',
            'oid_client_count' => 'nullable|string|max:100',
            'is_active'      => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $accessPoint->update($validated);
        ActivityLog::record('AP_UPDATED', "Access Point '{$accessPoint->name}' diperbarui");

        return redirect()->route('access-points.index')
            ->with('success', "Access Point '{$accessPoint->name}' berhasil diperbarui.");
    }

    public function destroy(AccessPoint $accessPoint)
    {
        $name = $accessPoint->name;
        $accessPoint->delete();
        ActivityLog::record('AP_DELETED', "Access Point '$name' dihapus");

        return redirect()->route('access-points.index')
            ->with('success', "Access Point '$name' berhasil dihapus.");
    }

    public function toggleActive(AccessPoint $accessPoint)
    {
        $accessPoint->update(['is_active' => ! $accessPoint->is_active]);
        $state = $accessPoint->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('AP_TOGGLED', "Access Point '{$accessPoint->name}' $state");

        return back()->with('success', "Access Point '{$accessPoint->name}' berhasil $state.");
    }

    public function poll(AccessPoint $accessPoint)
    {
        // Trigger manual SNMP poll for single AP
        try {
            $pollSucceeded = app(SnmpPoller::class)->pollDevice($accessPoint);

            if ($pollSucceeded) {
                return back()->with('success', "Polling berhasil untuk '{$accessPoint->name}'.");
            }

            return back()->with('error', "Polling gagal untuk '{$accessPoint->name}'. Tidak ada data SNMP valid yang diterima.");
        } catch (\Exception $e) {
            return back()->with('error', "Polling gagal: " . $e->getMessage());
        }
    }
}
