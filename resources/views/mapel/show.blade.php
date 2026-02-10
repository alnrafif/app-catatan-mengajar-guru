@extends('layouts.app')

@section('title', 'Detail Mata Pelajaran')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Mata Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-400">Informasi lengkap mata pelajaran {{ $mapel->nama_mapel }}</p>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('mapel.edit', $mapel) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('mapel.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Dasar</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kode Mata Pelajaran</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $mapel->kode_mapel }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama Mata Pelajaran</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $mapel->nama_mapel }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-layer-group text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Tingkat & Jurusan</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tingkat</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        {{ $mapel->tingkat == 'semua' ? 'Semua Tingkat' : $mapel->tingkat }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jurusan</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        {{ $mapel->jurusan ?? 'Semua Jurusan' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Jadwal</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jam Pelajaran</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $mapel->jam_pelajaran }} jam/minggu</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jenis</p>
                    @php
                        $jenisLabels = [
                            'wajib' => 'Wajib',
                            'peminatan' => 'Peminatan',
                            'lintas_minat' => 'Lintas Minat'
                        ];
                    @endphp
                    <p class="font-medium text-gray-800 dark:text-white">
                        {{ $jenisLabels[$mapel->jenis] }}
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Pengajar</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Kelompok</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $mapel->kelompok ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah Jadwal</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $mapel->jadwals->count() }} jadwal</p>
                </div>
            </div>
        </div>
    </div>

    @if($mapel->deskripsi)
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Deskripsi</h3>
        <p class="text-gray-700 dark:text-gray-300">{{ $mapel->deskripsi }}</p>
    </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                <i class="fas fa-calendar-alt mr-2"></i>
                Jadwal Mengajar
            </h3>
        </div>

        @if($mapel->jadwals->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Hari</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Waktu</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Guru</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Ruang</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($mapel->jadwals as $jadwal)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $jadwal->hari }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $jadwal->kelas->nama_kelas }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $jadwal->guru->nama }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                {{ $jadwal->ruang }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <div class="text-gray-400 dark:text-gray-500">
                    <i class="fas fa-calendar-times text-4xl mb-4"></i>
                    <p class="text-lg">Belum ada jadwal</p>
                    <p class="text-sm mt-2">Mata pelajaran ini belum memiliki jadwal mengajar</p>
                </div>
            </div>
        @endif
    </div>

    <div class="flex justify-end space-x-3 mt-6">
        <a href="{{ route('mapel.edit', $mapel) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-edit mr-2"></i>
            Edit Mata Pelajaran
        </a>

        @if($mapel->jadwals->count() == 0)
            <form action="{{ route('mapel.destroy', $mapel) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="if(confirm('Apakah Anda yakin ingin menghapus mata pelajaran {{ $mapel->nama_mapel }}?')) this.form.submit()"
                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus
                </button>
            </form>
        @else
            <button disabled class="inline-flex items-center px-4 py-2 bg-gray-400 text-white rounded-lg font-medium cursor-not-allowed">
                <i class="fas fa-trash mr-2"></i>
                Hapus (Ada Jadwal)
            </button>
        @endif
    </div>
</div>
@endsection
