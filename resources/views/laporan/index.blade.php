@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<link rel="stylesheet" href="{{ asset('css/laporan-custom.css') }}">
<div class="space-y-6">
    
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Laporan Sistem</h1>
        <p class="text-gray-600 dark:text-gray-400">Generate dan download laporan dalam format PDF</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        
        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Guru</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Data seluruh guru</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Data:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\Guru::count() }} Guru</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Status Aktif:</span>
                    <span class="font-medium text-green-600 dark:text-green-400">{{ App\Models\Guru::where('status', 'aktif')->count() }} Guru</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('laporan.guru') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'guru') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-green">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-graduate text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Siswa</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Data seluruh siswa</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Data:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\Siswa::count() }} Siswa</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Siswa Aktif:</span>
                    <span class="font-medium text-green-600 dark:text-green-400">{{ App\Models\Siswa::where('status', 'aktif')->count() }} Siswa</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('laporan.siswa') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'siswa') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-green">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-school text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Kelas</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Data kelas dan siswa</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Kelas:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\Kelas::where('status', 'aktif')->count() }} Kelas</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Kapasitas:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\Kelas::where('status', 'aktif')->sum('kapasitas') }} Siswa</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('laporan.kelas') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'kelas') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-green">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Jadwal</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Jadwal pelajaran</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Jadwal:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\Jadwal::count() }} Jadwal</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Jadwal Aktif:</span>
                    <span class="font-medium text-green-600 dark:text-green-400">{{ App\Models\Jadwal::where('status', 'aktif')->count() }} Jadwal</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('laporan.jadwal') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'jadwal') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-green">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-pink-500 to-rose-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Mata Pelajaran</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Data mata pelajaran</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Mapel:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\MataPelajaran::count() }} Mapel</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Jurusan:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\MataPelajaran::distinct('jurusan')->count('jurusan') }} Jurusan</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('mapel.index') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'mata-pelajaran') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-pink">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-cyan-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-check text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan Absensi</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Data absensi siswa</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Absensi:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\AbsensiSiswa::count() }} Data</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Hadir Hari Ini:</span>
                    <span class="font-medium text-green-600 dark:text-green-400">{{ App\Models\AbsensiSiswa::whereDate('tanggal', now())->where('status_kehadiran', 'hadir')->count() }} Siswa</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('absensi.index') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('absensi.export-pdf') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-teal">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="laporan-card">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-history text-white text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-bold text-gray-800 dark:text-white">Laporan History</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">History aktivitas sistem</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total Aktivitas:</span>
                    <span class="font-medium text-gray-800 dark:text-white">{{ App\Models\AktivitasLog::count() }} Aktivitas</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Hari Ini:</span>
                    <span class="font-medium text-blue-600 dark:text-blue-400">{{ App\Models\AktivitasLog::whereDate('created_at', now())->count() }} Aktivitas</span>
                </div>
            </div>
            <div class="mt-6 flex space-x-2">
                <a href="{{ route('aktivitas.index') }}" class="flex-1 btn-laporan btn-blue">
                    <i class="fas fa-eye mr-2"></i>Lihat
                </a>
                <form method="POST" action="{{ route('laporan.export', 'history') }}" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full btn-laporan btn-indigo">
                        <i class="fas fa-download mr-2"></i>PDF
                    </button>
                </form>
            </div>
        </div>

        <div class="statistik-box laporan-card lg:col-span-2">
            <h3>Statistik Sistem</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="statistik-item" style="border-left: 4px solid #2563eb;">
                    <div class="stat-number" style="color: #2563eb;">{{ App\Models\Guru::count() }}</div>
                    <div class="stat-title" style="color: #1f2937;">Total Guru</div>
                </div>
                <div class="statistik-item" style="border-left: 4px solid #16a34a;">
                    <div class="stat-number" style="color: #16a34a;">{{ App\Models\Siswa::where('status', 'aktif')->count() }}</div>
                    <div class="stat-title" style="color: #1f2937;">Siswa Aktif</div>
                </div>
                <div class="statistik-item" style="border-left: 4px solid #ea580c;">
                    <div class="stat-number" style="color: #ea580c;">{{ App\Models\Kelas::where('status', 'aktif')->count() }}</div>
                    <div class="stat-title" style="color: #1f2937;">Kelas Aktif</div>
                </div>
                <div class="statistik-item" style="border-left: 4px solid #9333ea;">
                    <div class="stat-number" style="color: #9333ea;">{{ App\Models\Jadwal::where('status', 'aktif')->count() }}</div>
                    <div class="stat-title" style="color: #1f2937;">Jadwal Aktif</div>
                </div>
            </div>
        </div>
    </div>

    <div class="quick-export-container">
        <h3>Quick Export</h3>
        <p>Export semua data cepat :</p>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <form method="POST" action="{{ route('laporan.export', 'guru') }}" class="btn-laporan btn-blue">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-chalkboard-teacher mr-2"></i>Guru
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'siswa') }}" class="btn-laporan btn-green">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-user-graduate mr-2"></i>Siswa
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'kelas') }}" class="btn-laporan btn-orange">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-school mr-2"></i>Kelas
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'jadwal') }}" class="btn-laporan btn-purple">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-calendar-alt mr-2"></i>Jadwal
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'mata-pelajaran') }}" class="btn-laporan btn-pink">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-book mr-2"></i>Mata Pelajaran
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'absensi') }}" class="btn-laporan btn-teal">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-user-check mr-2"></i>Absensi
                </button>
            </form>
            <form method="POST" action="{{ route('laporan.export', 'history') }}" class="btn-laporan btn-indigo">
                @csrf
                <button type="submit" class="w-full">
                    <i class="fas fa-history mr-2"></i>History
                </button>
            </form>
        </div>
    </div>
</div>
@endsection