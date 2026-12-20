<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query();

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($sub) use ($q) {
                $sub->where('aktor', 'like', "%{$q}%")
                    ->orWhere('aksi', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        $logs = $query->latest()->paginate(20)->withQueryString();
        $modulList = ActivityLog::select('modul')->distinct()->orderBy('modul')->pluck('modul');

        return view('activity_logs.index', compact('logs', 'modulList'));
    }
}
