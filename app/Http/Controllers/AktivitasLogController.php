<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AktivitasLogController extends Controller
{
    
    public function index(Request $request): View
    {
        $query = AktivitasLog::query()->with(['user', 'user.guru'])->latest();

        if ($request->has('user') && $request->user) {
            $query->forUser($request->user);
        }

        if ($request->has('action') && $request->action) {
            $query->forAction($request->action);
        }

        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $activities = $query->paginate(50);

        $users = $activities->pluck('user_name')->unique()->filter();
        $actions = AktivitasLog::distinct()->pluck('action')->filter();

        $stats = [
            'total' => AktivitasLog::count(),
            'today' => AktivitasLog::whereDate('created_at', now()->toDateString())->count(),
            'this_week' => AktivitasLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'by_subject' => AktivitasLog::distinct()->pluck('subject_type'),
        ];

        return view('histori.activity.index', compact('activities', 'users', 'actions', 'stats'));
    }

    public function show(AktivitasLog $aktivitas): View
    {
        return view('histori.activity.show', compact('aktivitas'));
    }

    public function destroy(AktivitasLog $aktivitas): RedirectResponse
    {
        $aktivitas->delete();

        return redirect()->route('aktivitas.index')
            ->with('success', 'Aktivitas log berhasil dihapus.');
    }

    public function clear(): RedirectResponse
    {
        AktivitasLog::query()->delete();

        return redirect()->route('aktivitas.index')
            ->with('success', 'Semua aktivitas log berhasil dihapus.');
    }
}
