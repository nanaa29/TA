<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::query();

        if ($request->search) {
            $query->where('activity', 'like', '%' . $request->search . '%');
        }

        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('owner.activity_log', compact('logs'));
    }
}
