@extends('layouts.app')

@section('title', 'Detail Absensi Kelas')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium rounded-md transition duration-150 ease-in-out mr-4">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Detail Absensi Kelas</h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">{{ $kelasData['kelas']->nama_kelas }} - {{ $kelasData['kelas']->kode_kelas }}</p>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <a href="{{ route('absensi.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Absensi
                    </a>
                    <form method="POST" action="{{ route('absensi.export-pdf') }}" class="inline-flex">
                        @csrf
                        <input type="hidden" name="kelas_id" value="{{ $kelasData['kelas']->id }}">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-file-pdf mr-2"></i>
                            PDF
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 mb-6">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari Siswa</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="pl-10 w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               placeholder="Nama siswa, NIS...">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" value="{{ $startDate }}" 
                           class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status Kehadiran</label>
                    <select name="status_kehadiran" class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="">Semua Status</option>
                        @foreach($statusKehadiran as $status)
                            <option value="{{ $status }}" {{ request('status_kehadiran') == $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end md:col-span-4">
                    <div class="flex space-x-2">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-filter mr-2"></i>
                            Filter
                        </button>
                        <a href="{{ route('absensi.show-kelas-detail', $kelasData['kelas']->id) }}" class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden mb-6">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 px-6 py-4 border-b border-blue-200 dark:border-blue-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-school text-white text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $kelasData['kelas']->nama_kelas }}</h3>
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                {{ $kelasData['kelas']->kode_kelas }} • Kapasitas: {{ $kelasData['kelas']->kapasitas }}
                                @if($kelasData['kelas']->waliKelas)
                                    • Wali Kelas: {{ $kelasData['kelas']->waliKelas->nama }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex space-x-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $kelasData['total_hari'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Hari</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $kelasData['total_absensi'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">Total Absensi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="grid grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-lg font-semibold text-green-600 dark:text-green-400">
                            {{ $kelasData['summary']['hadir'] }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Hadir</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-semibold text-blue-600 dark:text-blue-400">
                            {{ $kelasData['summary']['izin'] }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Izin</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-semibold text-yellow-600 dark:text-yellow-400">
                            {{ $kelasData['summary']['sakit'] }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Sakit</div>
                    </div>
                    <div class="text-center">
                        <div class="text-lg font-semibold text-red-600 dark:text-red-400">
                            {{ $kelasData['summary']['alpa'] }}
                        </div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">Alpa</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @forelse($kelasData['absensi_by_hari_dan_mapel'] as $tanggal => $mapelList)
                @php
                    $hariNama = \Carbon\Carbon::parse($tanggal)->format('l');
                    $tanggalFormat = \Carbon\Carbon::parse($tanggal)->format('d/m/Y');
                @endphp

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">

                    <div class="bg-gradient-to-r from-orange-50 to-yellow-50 dark:from-orange-900/20 dark:to-yellow-900/20 px-6 py-4 border-b border-orange-200 dark:border-orange-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center mr-4">
                                    <i class="fas fa-calendar-day text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                        {{ $hariNama }}
                                    </h3>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                        {{ $tanggalFormat }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $mapelList->count() }} mata pelajaran</div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-4">
                        @foreach($mapelList as $jadwalId => $absensiList)
                            @php
                                $firstAbsensi = $absensiList->first();
                                $jadwal = $firstAbsensi->jadwal;
                                $guru = $firstAbsensi->guru;
                                $mapel = $jadwal ? $jadwal->mataPelajaran : null;
                            @endphp

                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">

                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-chalkboard-teacher text-purple-600 dark:text-purple-400"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 dark:text-white">
                                                {{ $mapel ? $mapel->nama_mapel : 'Mata Pelajaran' }}
                                            </h4>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ $jadwal ? \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') : '-' }}
                                                <span class="ml-2"><i class="fas fa-user-tie mr-1"></i>{{ $guru ? $guru->nama : 'Guru' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $absensiList->count() }} siswa</div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-2">
                                    @foreach($absensiList as $absensi)
                                        <div class="flex items-center justify-between bg-white dark:bg-gray-800 rounded p-2">
                                            <div class="flex items-center">
                                                <div class="w-6 h-6 rounded-full bg-blue-100 dark:bg-blue-900/30 flex items-center justify-center mr-2">
                                                    <span class="text-xs text-blue-600 dark:text-blue-400 font-medium">
                                                        {{ substr($absensi->siswa->nama, 0, 1) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ $absensi->siswa->nama }}
                                                    </div>
                                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ $absensi->siswa->nis }}
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex items-center space-x-2">
                                                <span class="px-2 py-1 text-xs rounded-full 
                                                    @if($absensi->status_kehadiran == 'hadir') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                                    @elseif($absensi->status_kehadiran == 'izin') bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200
                                                    @elseif($absensi->status_kehadiran == 'sakit') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                                                    @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                                                    {{ ucfirst($absensi->status_kehadiran) }}
                                                </span>
                                                @if($absensi->keterangan)
                                                    <div class="text-xs text-gray-500 dark:text-gray-400" title="{{ $absensi->keterangan }}">
                                                        <i class="fas fa-info-circle"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full mb-4">
                        <i class="fas fa-calendar-times text-gray-400 dark:text-gray-500 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak Ada Absensi</h3>
                    <p class="text-gray-500 dark:text-gray-400">Tidak ada absensi untuk kelas ini dalam periode {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
