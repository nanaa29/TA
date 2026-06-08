<?php

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

function logActivity($activity)
{
    if (Auth::check()) {
        ActivityLog::create([
            'user_name' => Auth::user()->name,
            'role' => Auth::user()->role,
            'activity' => $activity
        ]);
    }
}
