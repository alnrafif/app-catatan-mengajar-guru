@extends('layouts.app')

@section('title', 'Absensi Per Kelas')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Absensi Per Kelas</h1>
            <p class="text-gray-600 dark:text-gray-400">Pilih kelas untuk melakukan absensi siswa</p>
        </div>

        <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($kelas as $k)
        <a href="{{ route('absensi.absensi-kelas', $k->id) }}" 
           class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 hover:shadow-xl transition-all duration-200 transform hover:-translate-y-1">
            <div class="flex flex-col items-center text-center">
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-school text-blue-600 dark:text-blue-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-2">
                    {{ $k->nama_kelas }}
                </h3>
                <p class="text-gray-600 dark:text-gray-400 mb-3">
                    {{ $k->kode_kelas }}
                </p>
                <div class="flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                    <span>
                        <i class="fas fa-user-graduate mr-1"></i>
                        {{ $k->siswas->count() }} Siswa
                    </span>
                    <span>
                        <i class="fas fa-user-tie mr-1"></i>
                        {{ $k->waliKelas->nama ?? '-' }}
                    </span>
                </div>
                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 w-full">
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400">
                        <span>Kapasitas: {{ $k->kapasitas }}</span>
                        <span>Terisi: {{ $k->siswas->count() }}</span>
                    </div>
                    <div class="mt-2 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(($k->siswas->count() / $k->kapasitas) * 100, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-full text-center py-12">
            <div class="text-gray-400 dark:text-gray-500">
                <i class="fas fa-school text-4xl mb-4"></i>
                <p class="text-lg">Tidak ada kelas tersedia</p>
                <p class="text-sm mt-2">Tambahkan kelas terlebih dahulu</p>
                <a href="{{ route('kelas.create') }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    <i class="fas fa-plus mr-2"></i>Tambah Kelas
                </a>
            </div>
        </div>
        @endforelse
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-school text-blue-600 dark:text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700 dark:text-blue-300">Total Kelas</p>
                    <p class="text-xl font-bold text-blue-800 dark:text-blue-200">{{ $kelas->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-graduate text-green-600 dark:text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 dark:text-green-300">Total Siswa</p>
                    <p class="text-xl font-bold text-green-800 dark:text-green-200">{{ $kelas->sum(function($k) { return $k->siswas->count(); }) }}</p>
                </div>
            </div>
        </div>

        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-percentage text-purple-600 dark:text-purple-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-purple-700 dark:text-purple-300">Rata-rata Kapasitas</p>
                    <p class="text-xl font-bold text-purple-800 dark:text-purple-200">
                        {{ $kelas->count() > 0 ? round($kelas->sum(function($k) { return $k->siswas->count(); }) / $kelas->sum('kapasitas') * 100, 1) : 0 }}%
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
