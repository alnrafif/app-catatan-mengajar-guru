@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    Selamat Datang, <span class="text-blue-600 dark:text-blue-400">{{ Auth::user()->name }}!</span>
                </h1>
                <p class="text-gray-600 dark:text-gray-400 mt-2">
                    Anda login sebagai <span class="font-semibold text-purple-600 dark:text-purple-400">Administrator</span>
                </p>
            </div>

            <div class="mt-4 md:mt-0">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-50 dark:bg-blue-900/20">
                    <i class="fas fa-clock text-blue-600 dark:text-blue-400 mr-2"></i>
                    <span class="text-sm text-blue-700 dark:text-blue-300">
                        {{ now()->translatedFormat('l, d F Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Guru</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_guru'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center text-green-600 dark:text-green-400 text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>+{{ $stats['guru_aktif'] ?? 0 }} aktif</span>
                </div>
                <a href="{{ route('guru.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                    Lihat →
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-graduate text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Siswa</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_siswa'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center text-green-600 dark:text-green-400 text-sm">
                    <i class="fas fa-users mr-1"></i>
                    <span>{{ $stats['kelas_terisi'] ?? 0 }} di kelas</span>
                </div>
                <a href="{{ route('siswa.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                    Lihat →
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-school text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Kelas</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_kelas'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center text-blue-600 dark:text-blue-400 text-sm">
                    <i class="fas fa-layer-group mr-1"></i>
                    <span>3 Tingkat</span>
                </div>
                <a href="{{ route('kelas.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                    Lihat →
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Jadwal</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">{{ $stats['total_jadwal'] ?? 0 }}</h3>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between">
                <div class="flex items-center text-green-600 dark:text-green-400 text-sm">
                    <i class="fas fa-check-circle mr-1"></i>
                    <span>Aktif</span>
                </div>
                <a href="{{ route('jadwal.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                    Lihat →
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white">
            <i class="fas fa-bolt text-yellow-500 mr-2"></i>
            Quick Actions
        </h2>
        <span class="text-sm text-gray-500 dark:text-gray-400">Akses cepat</span>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">

        <a href="{{ route('guru.create') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 hover:from-blue-100 hover:to-blue-200 dark:hover:from-blue-900/30 dark:hover:to-blue-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-user-plus text-blue-600 dark:text-blue-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Guru</span>
        </a>

        <a href="{{ route('siswa.create') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 hover:from-green-100 hover:to-green-200 dark:hover:from-green-900/30 dark:hover:to-green-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-user-graduate text-green-600 dark:text-green-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Siswa</span>
        </a>

        <a href="{{ route('kelas.create') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-900/10 hover:from-orange-100 hover:to-orange-200 dark:hover:from-orange-900/30 dark:hover:to-orange-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-plus-circle text-orange-600 dark:text-orange-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Kelas</span>
        </a>

        @if(Auth::user()->role === 'admin')

        <a href="{{ route('mapel.create') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-900/10 hover:from-indigo-100 hover:to-indigo-200 dark:hover:from-indigo-900/30 dark:hover:to-indigo-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-book text-indigo-600 dark:text-indigo-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Mapel</span>
        </a>

        <a href="{{ route('users.index') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-900/10 hover:from-red-100 hover:to-red-200 dark:hover:from-red-900/30 dark:hover:to-red-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-users text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Manajemen Akun</span>
        </a>
        @endif

        <a href="{{ route('jadwal.create') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 hover:from-purple-100 hover:to-purple-200 dark:hover:from-purple-900/30 dark:hover:to-purple-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-calendar-plus text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Buat Jadwal</span>
        </a>

        <a href="{{ route('laporan.index') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-cyan-50 to-cyan-100 dark:from-cyan-900/20 dark:to-cyan-900/10 hover:from-cyan-100 hover:to-cyan-200 dark:hover:from-cyan-900/30 dark:hover:to-cyan-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-cyan-100 dark:bg-cyan-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-file-export text-cyan-600 dark:text-cyan-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Export Laporan</span>
        </a>

        <a href="{{ route('laporan.index') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-900/10 hover:from-indigo-100 hover:to-indigo-200 dark:hover:from-indigo-900/30 dark:hover:to-indigo-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-indigo-100 dark:bg-indigo-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-journal-whills text-indigo-600 dark:text-indigo-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Catatan</span>
        </a>

        <a href="{{ route('laporan.index') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-900/20 dark:to-emerald-900/10 hover:from-emerald-100 hover:to-emerald-200 dark:hover:from-emerald-900/30 dark:hover:to-emerald-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-user-check text-emerald-600 dark:text-emerald-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Absensi</span>
        </a>

        {{--<a href="{{ route('activity.index') }}" 
           class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-900/10 hover:from-amber-100 hover:to-amber-200 dark:hover:from-amber-900/30 dark:hover:to-amber-900/20 transition-all duration-200">
            <div class="w-12 h-12 bg-amber-100 dark:bg-amber-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                <i class="fas fa-history text-amber-600 dark:text-amber-400 text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">History</span>
        </a>--}}
    </div>
</div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                    <i class="fas fa-history text-purple-500 mr-2"></i>
                    Aktivitas Terbaru
                </h2>
                <a href="{{ route('histori.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                    Lihat semua →
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentActivities ?? [] as $activity)
                    <div class="flex items-start p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-history text-blue-600 dark:text-blue-400"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $activity->user_name }}
                                </p>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $activity->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                {{ ucfirst($activity->action) }} {{ $activity->subject_type ? $activity->subject_type : '' }}
                                @if($activity->description)
                                    - {{ $activity->description }}
                                @endif
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500 dark:text-gray-400">
                        <i class="fas fa-history text-4xl mb-3"></i>
                        <p>Belum ada aktivitas terbaru</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                <i class="fas fa-server text-gray-500 mr-2"></i>
                Status Sistem
                <span class="text-xs font-normal text-gray-500 ml-2">Auto-updating every 5 seconds</span>
            </h2>
            <div class="flex items-center space-x-2">
                <button onclick="updateSystemStatus()" 
                        class="text-sm px-3 py-1 bg-gray-100 dark:bg-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                    <i class="fas fa-sync-alt mr-1"></i>
                    <span>Refresh</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            @php
                $db = $systemStatus['database'] ?? [];
                $isOnline = ($db['status'] ?? '') === 'online';
                $responseTime = $db['response_time'] ?? 0;
                $color = $isOnline ? 'green' : 'red';
            @endphp

            <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Database</p>
                            <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                REALTIME
                            </span>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1" data-status="database">
                            {{ $isOnline ? 'Online' : 'Offline' }}
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1" data-response="database">
                            {{ $responseTime }} ms
                        </p>
                    </div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-database text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                    </div>
                </div>
                <div class="flex items-center text-{{ $color }}-600 dark:text-{{ $color }}-400 text-sm" data-message="database">
                    <i class="fas {{ $isOnline ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
                    <span>{{ $db['message'] ?? 'Checking...' }}</span>
                </div>
            </div>

            @php
                $storage = $systemStatus['storage'] ?? [];
                $percentage = $storage['percentage'] ?? 0;
                $color = $storage['color'] ?? 'yellow';
                $isReal = $storage['is_real'] ?? false;
            @endphp

            <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200"
                 id="storage-details">

                <div class="flex items-center justify-between mb-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Storage Usage</p>
                            @if($isReal)
                                <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                    REALTIME
                                </span>
                            @endif
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1" data-storage-used>
                            {{ $storage['used_formatted'] ?? '0 GB' }}
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            {{ $storage['total_files'] ?? 0 }} files • {{ $storage['total_bytes'] ? number_format($storage['total_bytes'] / 1024 / 1024, 0) : 0 }} MB total
                        </p>
                    </div>
                    <div class="relative">
                        <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-hdd text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                    </div>
                </div>

                <div class="space-y-3">

                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                        <span data-storage-percent>{{ $percentage }}%</span> used
                        <span>{{ 100 - $percentage }}% free ({{ $storage['free_gb'] ?? 0 }} GB)</span>
                    </div>

                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                        <div class="bg-{{ $color }}-500 h-2.5 rounded-full transition-all duration-500" 
                             data-storage-bar
                             style="width: {{ $percentage }}%"></div>
                    </div>

                    <div id="storage-breakdown" class="hidden space-y-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Storage Breakdown:</p>
                        @if(isset($storage['breakdown']) && count($storage['breakdown']) > 0)
                            <div class="space-y-1 max-h-40 overflow-y-auto pr-2">
                                @foreach($storage['breakdown'] as $item)
                                    @if($item['size_mb'] > 0)
                                    <div class="flex items-center justify-between text-xs">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 bg-{{ $item['color'] ?? 'gray' }}-500 rounded-full mr-2"></div>
                                            <span class="text-gray-700 dark:text-gray-300 truncate max-w-[120px]">
                                                {{ $item['name'] }}
                                            </span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-gray-600 dark:text-gray-400">
                                                {{ $item['formatted'] }}
                                            </span>
                                            <span class="text-gray-500">
                                                ({{ $item['percentage'] }}%)
                                            </span>
                                        </div>
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="flex justify-between items-center pt-3 border-t border-gray-100 dark:border-gray-700">
                        <button onclick="toggleStorageDetails()" 
                                class="text-xs text-gray-600 hover:text-gray-800 dark:text-gray-400 dark:hover:text-gray-200 
                                       flex items-center gap-1 transition-colors">
                            <i class="fas text-xs fa-chevron-down" id="storage-toggle-icon"></i>
                            <span id="storage-toggle-text">Show Details</span>
                        </button>

                        <span class="text-xs text-gray-400">
                            Updated: <span id="storage-time">{{ \Carbon\Carbon::parse($storage['last_checked'] ?? now())->format('H:i:s') }}</span>
                        </span>
                    </div>
                </div>
            </div>

            @php
                $users = $systemStatus['users'] ?? [];
                $count = $users['count'] ?? 0;
                $userList = $users['users'] ?? [];
                $color = 'blue';
            @endphp

            <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Users Online</p>
                            <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300">
                                REALTIME
                            </span>
                        </div>
                        <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1" data-users-count>
                            {{ $count }} Active
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1" data-users-message>
                            {{ $users['message'] ?? 'No users online' }}
                        </p>

                        @if($count > 0)
                        <div class="mt-4 space-y-2">
                            @foreach($userList as $user)
                            <div class="flex items-center gap-3 p-2 bg-white dark:bg-gray-700 rounded-lg">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-user text-white text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $user['name'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ $user['email'] }}</p>
                                </div>
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 text-xs">
                                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                        Online
                                    </span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                    <div class="relative ml-4">
                        <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                            <i class="fas fa-users text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
                        </div>
                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .hover-card {
        transition: all 0.3s ease;
    }

    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endpush

@push('scripts')
<script>
// Toast Notification Function
function showStatusToast(message, type = 'success') {
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';

    toast.className = `fixed top-4 right-4 ${bgColor} text-white px-4 py-3 rounded-lg shadow-lg z-50 flex items-center gap-2 animate-fade-in`;
    toast.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(-10px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Toggle Storage Details
function toggleStorageDetails() {
    const breakdown = document.getElementById('storage-breakdown');
    const icon = document.getElementById('storage-toggle-icon');
    const text = document.getElementById('storage-toggle-text');

    if (breakdown.classList.contains('hidden')) {
        breakdown.classList.remove('hidden');
        icon.classList.replace('fa-chevron-down', 'fa-chevron-up');
        text.textContent = 'Hide Details';
    } else {
        breakdown.classList.add('hidden');
        icon.classList.replace('fa-chevron-up', 'fa-chevron-down');
        text.textContent = 'Show Details';
    }
}

// Update System Status Function
function updateSystemStatus() {
    fetch('{{ route("system-status") }}')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update database status
                const dbStatus = document.querySelector('[data-status="database"]');
                const dbResponse = document.querySelector('[data-response="database"]');
                const dbMessage = document.querySelector('[data-message="database"]');

                if (dbStatus) dbStatus.textContent = data.data.database.status === 'online' ? 'Online' : 'Offline';
                if (dbResponse) dbResponse.textContent = data.data.database.response_time + ' ms';
                if (dbMessage) dbMessage.textContent = data.data.database.message;

                // Update storage
                const storageUsed = document.querySelector('[data-storage-used]');
                const storagePercent = document.querySelector('[data-storage-percent]');
                const storageBar = document.querySelector('[data-storage-bar]');
                const storageTime = document.getElementById('storage-time');

                if (storageUsed) storageUsed.textContent = data.data.storage.used_formatted;
                if (storagePercent) {
                    storagePercent.textContent = data.data.storage.percentage + '%';
                }
                if (storageBar) storageBar.style.width = data.data.storage.percentage + '%';

                // Update storage time with current timestamp
                if (storageTime) {
                    const now = new Date();
                    const hours = String(now.getHours()).padStart(2, '0');
                    const minutes = String(now.getMinutes()).padStart(2, '0');
                    const seconds = String(now.getSeconds()).padStart(2, '0');
                    storageTime.textContent = `${hours}:${minutes}:${seconds}`;
                }

                // Update users
                const usersCount = document.querySelector('[data-users-count]');
                const usersMessage = document.querySelector('[data-users-message]');

                if (usersCount) usersCount.textContent = data.data.users.count + ' Active';
                if (usersMessage) usersMessage.textContent = data.data.users.message;

                // Show success toast
                //showStatusToast('Status berhasil diperbarui', 'success');

                //console.log('Status updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating status:', error);
            showStatusToast('Gagal memperbarui status', 'error');
        });
}

// Auto-refresh setiap 5 detik
setInterval(updateSystemStatus, 5000);

// Initial update on page load
document.addEventListener('DOMContentLoaded', updateSystemStatus);
</script>

<style>
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease;
}
</style>
@endpush
@endsection