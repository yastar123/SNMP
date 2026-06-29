<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qb) use ($q) {
                $qb->where('action', 'like', "%$q%")
                   ->orWhere('description', 'like', "%$q%");
            });
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $logs    = $query->paginate(25)->withQueryString();
        $actions = ActivityLog::distinct()->orderBy('action')->pluck('action');

        return view('logs.index', compact('logs', 'actions'));
    }

    public function clear(Request $request)
    {
        $days = $request->integer('days', 30);
        $count = ActivityLog::where('created_at', '<', now()->subDays($days))->count();
        ActivityLog::where('created_at', '<', now()->subDays($days))->delete();

        return back()->with('success', "$count log lama berhasil dihapus.");
    }
}
