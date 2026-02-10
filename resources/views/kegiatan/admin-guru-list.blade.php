@extends('layouts.app')

@section('title')
    Kegiatan Mengajar - Admin
@endsection

@section('header')
    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Kegiatan Mengajar</h1>
            <p class="text-gray-600 dark:text-gray-400">Manajemen dan monitoring kegiatan mengajar guru</p>
        </div>
        <div class="flex gap-3 mt-4 md:mt-0">
            <a href="{{ route('admin.kegiatan.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i>
                Tambah Kegiatan
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/40 rounded-full">
                        <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $gurus->total() }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Guru</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 dark:bg-green-900/40 rounded-full">
                        <i class="fas fa-book text-green-600 dark:text-green-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $gurus->sum(function($guru) { return $guru->kegiatan_count ?? 0; }) }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Total Kegiatan</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 dark:bg-orange-900/40 rounded-full">
                        <i class="fas fa-calendar-day text-orange-600 dark:text-orange-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $gurus->sum(function($guru) { return $guru->kegiatan_hari_ini_count ?? 0; }) }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Kegiatan Hari Ini</p>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/40 rounded-full">
                        <i class="fas fa-user-check text-purple-600 dark:text-purple-400 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $gurus->filter(function($guru) { return $guru->kegiatan_hari_ini_count > 0; })->count() }}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Guru Aktif Hari Ini</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Guru</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Wali Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Kegiatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kegiatan Hari Ini</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($gurus as $guru)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        @if($guru->guru && $guru->guru->foto)
                                            <img src="{{ asset('storage/' . $guru->guru->foto) }}" 
                                                 alt="Avatar {{ $guru->name }}" 
                                                 class="h-10 w-10 rounded-full object-cover mr-3"
                                                 onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                                        @else
                                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center mr-3">
                                                <span class="text-white text-sm font-medium">{{ substr($guru->name, 0, 1) }}</span>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $guru->name }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400">NIP: {{ $guru->guru->nip ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        <i class="fas fa-envelope text-gray-400 dark:text-gray-500 mr-2"></i>
                                        {{ $guru->email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @if($guru->guru && $guru->guru->kelas)
                                        <div class="flex flex-wrap gap-1">
                                            <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-800 dark:text-purple-300 rounded-full text-xs font-medium">
                                                {{ $guru->guru->kelas->nama_kelas }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-600">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        <i class="fas fa-book text-blue-500 dark:text-blue-400 mr-2"></i>
                                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 rounded-full text-xs font-medium">
                                            {{ $guru->kegiatan_count ?? 0 }} Kegiatan
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @if($guru->kegiatan_hari_ini_count > 0)
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-check text-green-500 dark:text-green-400 mr-2"></i>
                                            <span class="px-2 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 rounded-full text-xs font-medium">
                                                {{ $guru->kegiatan_hari_ini_count }} Hari Ini
                                            </span>
                                        </div>
                                    @else
                                        <div class="flex items-center">
                                            <i class="fas fa-calendar-times text-gray-400 dark:text-gray-500 mr-2"></i>
                                            <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 rounded-full text-xs font-medium">
                                                0 Hari Ini
                                            </span>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.kegiatan.guru', $guru->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 inline-flex items-center px-3 py-1 rounded-md border border-indigo-300 dark:border-indigo-600 hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors duration-200"
                                           title="Lihat Kegiatan Guru">
                                            <i class="fas fa-eye mr-1"></i>
                                            Show
                                        </a>
                                        <a href="{{ route('admin.kegiatan.create') }}?guru_id={{ $guru->id }}" 
                                           class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 inline-flex items-center px-3 py-1 rounded-md border border-green-300 dark:border-green-600 hover:border-green-400 dark:hover:border-green-500 transition-colors duration-200"
                                           title="Tambah Kegiatan untuk Guru">
                                            <i class="fas fa-plus mr-1"></i>
                                            Add
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-users text-gray-400 dark:text-gray-600 text-4xl mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Belum ada data guru</h3>
                                        <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada guru yang terdaftar dalam sistem.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($gurus->hasPages())
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700 dark:text-gray-300">
                            Menampilkan {{ $gurus->firstItem() }} sampai {{ $gurus->lastItem() }} dari {{ $gurus->total() }} guru
                        </div>
                        <div class="flex space-x-2">
                            @if($gurus->onFirstPage())
                                <span class="px-3 py-1 text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 rounded-md text-sm font-medium">Previous</span>
                            @else
                                <a href="{{ $gurus->previousPageUrl() }}" 
                                   class="px-3 py-1 text-white bg-blue-600 dark:bg-blue-700 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-200">
                                    Previous
                                </a>
                            @endif

                            @if($gurus->hasMorePages())
                                <a href="{{ $gurus->nextPageUrl() }}" 
                                   class="px-3 py-1 text-white bg-blue-600 dark:bg-blue-700 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-200">
                                    Next
                                </a>
                            @else
                                <span class="px-3 py-1 text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 rounded-md text-sm font-medium">Next</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
