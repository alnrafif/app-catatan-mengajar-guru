<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use App\Models\SistemLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class HistoriController extends Controller
{
    
    public function index(Request $request): View
    {

        $activityQuery = AktivitasLog::query()->with('user')
            ->whereNotIn('action', ['login', 'logout', 'login_failed'])
            ->latest();

        if ($request->filled('user') && !empty($request->user)) {
            $activityQuery->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%');
            });
        }
        
        if ($request->filled('action') && !empty($request->action)) {
            $activityQuery->where('action', $request->action);
        }
        
        if ($request->filled('start_date') && !empty($request->start_date)) {
            $activityQuery->whereDate('created_at', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date') && !empty($request->end_date)) {
            $activityQuery->whereDate('created_at', '<=', $request->end_date);
        }
        
        $activityLogs = $activityQuery->paginate(50)->withQueryString();

        $loginQuery = AktivitasLog::query()->with('user')
            ->whereIn('action', ['login', 'logout', 'login_failed'])
            ->latest();

        if ($request->filled('system_action') && !empty($request->system_action)) {
            $loginQuery->where('action', $request->system_action);
        }
        
        if ($request->filled('system_start_date') && !empty($request->system_start_date)) {
            $loginQuery->whereDate('created_at', '>=', $request->system_start_date);
        }
        
        if ($request->filled('system_end_date') && !empty($request->system_end_date)) {
            $loginQuery->whereDate('created_at', '<=', $request->system_end_date);
        }
        
        $systemLogs = $loginQuery->paginate(50)->withQueryString();

        $activityActions = AktivitasLog::whereNotIn('action', ['login', 'logout', 'login_failed'])->distinct()->pluck('action')->sort();
        $systemActions = ['login', 'logout', 'login_failed'];
        $systemModels = [];
        
        return view('histori.index', compact(
            'activityLogs', 
            'systemLogs', 
            'activityActions', 
            'systemActions', 
            'systemModels'
        ));
    }
}
