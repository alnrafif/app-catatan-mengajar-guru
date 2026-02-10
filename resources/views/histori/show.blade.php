@extends('layouts.app')

@section('title', 'Detail History')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail History</h1>
            <p class="text-gray-600 dark:text-gray-400">Informasi lengkap aktivitas</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('aktivitas.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            <form method="POST" action="{{ route('aktivitas.destroy', $history) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus history ini?')">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi User</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">User:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $history->user_name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">IP Address:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $history->ip_address ?: '-' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">User Agent:</span>
                            <span class="font-medium text-gray-800 dark:text-white text-sm" title="{{ $history->user_agent }}">
                                {{ $history->user_agent ? Str::limit($history->user_agent, 50) : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Aktivitas</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Aksi:</span>
                            @php
                                $actionColors = [
                                    'create' => 'green',
                                    'update' => 'blue',
                                    'delete' => 'red',
                                    'login' => 'purple',
                                    'logout' => 'gray'
                                ];
                                $color = $actionColors[$history->action] ?? 'gray';
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 
                                text-{{ $color }}-800 dark:text-{{ $color }}-200">
                                {{ ucfirst($history->action) }}
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Subject:</span>
                            <span class="font-medium text-gray-800 dark:text-white">
                                @if($history->subject_type)
                                    {{ class_basename($history->subject_type) }} #{{ $history->subject_id }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Waktu:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $history->created_at->format('d/m/Y H:i:s') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if($history->description)
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Deskripsi</h3>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <p class="text-gray-800 dark:text-gray-200">{{ $history->description }}</p>
                </div>
            </div>
            @endif

            @if($history->subject)
            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Detail Subject</h3>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <pre class="text-sm text-gray-800 dark:text-gray-200 overflow-x-auto">{{ json_encode($history->subject, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
