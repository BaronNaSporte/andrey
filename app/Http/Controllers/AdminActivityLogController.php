<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class AdminActivityLogController extends Controller
{
    public function index(): View
    {
        $logs = ActivityLog::query()->latest()->paginate(30);

        return view('admin.logs.index', compact('logs'));
    }
}
