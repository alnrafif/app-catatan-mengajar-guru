@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="container mx-auto px-4 py-6">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Dashboard Guru</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Selamat datang di dashboard mengajar</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                    <i class="fas fa-book text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Kegiatan Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $kegiatanHariIni }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                    <i class="fas fa-calendar text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Jadwal Hari Ini</p>
                    <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $jadwalHariIni }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Aksi Cepat</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <a href="{{ route('kegiatan.create') }}" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-plus-circle text-blue-600 dark:text-blue-400 mr-3"></i>
                <span class="text-gray-800 dark:text-white">Input Kegiatan</span>
            </a>
            <a href="{{ route('kegiatan.index') }}" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-list text-green-600 dark:text-green-400 mr-3"></i>
                <span class="text-gray-800 dark:text-white">Daftar Kegiatan</span>
            </a>
            <a href="{{ route('absensi.index') }}" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-user-check text-purple-600 dark:text-purple-400 mr-3"></i>
                <span class="text-gray-800 dark:text-white">Input Absensi</span>
            </a>
            <a href="{{ route('jadwal.my-schedule') }}" class="flex items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors">
                <i class="fas fa-calendar-alt text-orange-600 dark:text-orange-400 mr-3"></i>
                <span class="text-gray-800 dark:text-white">Jadwal Saya</span>
            </a>
        </div>
    </div>
</div>
@endsection
