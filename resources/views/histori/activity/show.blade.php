@extends('layouts.app')

@section('title', 'Detail Aktivitas')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <a href="{{ route('aktivitas.index') }}" class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Riwayat
    </a>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <div class="flex items-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
            <div class="w-16 h-16 bg-{{ $aktivitas->getColor() }}-100 dark:bg-{{ $aktivitas->getColor() }}-900/30 rounded-xl flex items-center justify-center">
                <i class="fas {{ $aktivitas->getIcon() }} text-{{ $aktivitas->getColor() }}-600 dark:text-{{ $aktivitas->getColor() }}-400 text-2xl"></i>
            </div>
            <div class="ml-6">
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    {{ \App\Models\AktivitasLog::getActionLabel($aktivitas->action) }} {{ $aktivitas->getSubjectLabel() }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Oleh <span class="font-semibold text-{{ $aktivitas->getColor() }}-600 dark:text-{{ $aktivitas->getColor() }}-400">{{ $aktivitas->user->name }}</span>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Waktu</label>
                <p class="text-gray-800 dark:text-white">{{ $aktivitas->created_at->format('d M Y, H:i:s') }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $aktivitas->created_at->diffForHumans() }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pengguna</label>
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-600 dark:text-blue-400"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 dark:text-white">{{ $aktivitas->user->name }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $aktivitas->user->email }}</p>
                    </div>
                </div>
            </div>

            <div>
                
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Subjek</label>
                <p class="text-gray-800 dark:text-white">{{ $aktivitas->getSubjectLabel() }}</p>
            </div>
        </div>

        <div class="mb-8 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
            <p class="text-gray-800 dark:text-white">{{ $aktivitas->description }}</p>
        </div>

        @if($aktivitas->old_values)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Nilai Lama</h3>
            <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-900/50 rounded-lg p-4">
                <pre class="text-sm text-gray-800 dark:text-gray-200 overflow-x-auto">{{ json_encode($aktivitas->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
        @endif

        @if($aktivitas->new_values)
        <div class="mb-8">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Nilai Baru</h3>
            <div class="bg-green-50 dark:bg-green-900/10 border border-green-200 dark:border-green-900/50 rounded-lg p-4">
                <pre class="text-sm text-gray-800 dark:text-gray-200 overflow-x-auto">{{ json_encode($aktivitas->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        </div>
        @endif

        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">User Agent</label>
            <p class="text-xs text-gray-600 dark:text-gray-400 break-all">{{ $aktivitas->user_agent ?? 'N/A' }}</p>
        </div>
    </div>
</div>
@endsection
