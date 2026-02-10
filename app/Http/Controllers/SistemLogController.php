<?php

namespace App\Http\Controllers;

use App\Models\SistemLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SistemLogController extends Controller
{
    
    public function index(Request $request): View
    {
        $query = SistemLog::query()->with('user')->latest();

        if ($request->has('user') && $request->user) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->user . '%');
            });
        }

        if ($request->has('action') && $request->action) {
            $query->where('action', $request->action);
        }

        if ($request->has('model') && $request->model) {
            $query->where('model', $request->model);
        }

        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $systemLogs = $query->paginate(50)->withQueryString();

        $actions = SistemLog::distinct()->pluck('action')->sort();
        $models = SistemLog::distinct()->pluck('model')->sort();

        return view('log-sistem.index', compact('systemLogs', 'actions', 'models'));
    }

    public function show(SistemLog $systemLog): View
    {
        $systemLog->load('user');
        return view('log-sistem.show', compact('systemLog'));
    }

    public function destroy(SistemLog $systemLog)
    {
        $systemLog->delete();
        return redirect()->route('log-sistem.index')
            ->with('success', 'Log sistem berhasil dihapus.');
    }

    public function clear()
    {
        SistemLog::truncate();
        return redirect()->route('log-sistem.index')
            ->with('success', 'Semua log sistem berhasil dihapus.');
    }
}
