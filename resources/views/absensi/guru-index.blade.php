@extends('layouts.app')

@section('title', 'Absensi Mengajar')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Absensi Mengajar</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola absensi siswa untuk jadwal hari ini</p>
            </div>

            @if(session('success'))
                <div class="mb-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-200 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-200 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if($jadwalHariIni->count() == 0)

                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 dark:bg-gray-700 rounded-full mb-4">
                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Tidak Ada Kelas Hari Ini</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">Anda tidak memiliki jadwal mengajar untuk hari ini.</p>
                    <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Refresh Halaman
                    </a>
                </div>
            @else

                <div class="space-y-6">
                    @foreach($jadwalHariIni as $jadwal)
                        @php
                            $absensiKelas = $absensiHariIni->get($jadwal->kelas_id, collect());
                        @endphp

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">

                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 px-6 py-4 border-b border-blue-200 dark:border-blue-800">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-users text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel }}</h3>
                                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                            </div>
                                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                <i class="fas fa-school ml-3 mr-1"></i>
                                                {{ $jadwal->kelas->nama_kelas }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        @if($absensiKelas->count() > 0)
                                            <span class="inline-flex items-center px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Sudah Diabsen
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-medium">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                Belum Diabsen
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                @if($absensiKelas->count() > 0)

                                    <div class="space-y-4">
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                            @foreach($absensiKelas as $absensi)
                                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                    <div class="flex items-center justify-between mb-2">
                                                        <span class="font-medium text-gray-900 dark:text-white">{{ $absensi->siswa->nama }}</span>
                                                        <div class="flex items-center space-x-2">
                                                            <span class="px-2 py-1 text-xs rounded-full 
                                                                @if($absensi->status_kehadiran == 'hadir') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                                                @elseif($absensi->status_kehadiran == 'izin') bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200
                                                                @elseif($absensi->status_kehadiran == 'sakit') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                                                                @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                                                                {{ strtoupper($absensi->status_kehadiran) }}
                                                            </span>
                                                            <a href="{{ route('absensi.edit', $absensi->id) }}" 
                                                               class="inline-flex items-center px-2 py-1 bg-indigo-600 hover:bg-indigo-700 text-white text-xs rounded-md transition duration-150 ease-in-out"
                                                               title="Edit Absensi">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                    @if($absensi->keterangan)
                                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ $absensi->keterangan }}</p>
                                                    @endif
                                                    @if($absensi->jam_masuk)
                                                        <p class="text-xs text-gray-500 dark:text-gray-500">Masuk: {{ $absensi->jam_masuk }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <a href="{{ route('absensi.show-by-jadwal', $jadwal->id) }}" 
                                               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                <i class="fas fa-eye mr-2"></i>
                                                Lihat Detail
                                            </a>
                                            <a href="{{ route('absensi.edit-by-jadwal', $jadwal->id) }}" 
                                               class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                <i class="fas fa-edit mr-2"></i>
                                                Edit Semua
                                            </a>
                                        </div>
                                    </div>
                                @else

                                    <form method="POST" action="{{ route('absensi.store-by-jadwal') }}" class="space-y-4">
                                        @csrf
                                        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">

                                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                            <h4 class="font-medium text-gray-900 dark:text-white mb-3">Daftar Siswa - {{ $jadwal->kelas->nama_kelas }}</h4>

                                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                                @php
                                                    $siswas = \App\Models\Siswa::where('kelas_id', $jadwal->kelas_id)
                                                        ->where('status', 'aktif')
                                                        ->orderBy('nama')
                                                        ->get();
                                                @endphp

                                                @foreach($siswas as $siswa)
                                                    <div class="bg-white dark:bg-gray-800 rounded-lg p-3 border border-gray-200 dark:border-gray-600">
                                                        <div class="flex items-center justify-between mb-2">
                                                            <span class="font-medium text-gray-900 dark:text-white text-sm">{{ $siswa->nama }}</span>
                                                            <span class="text-xs text-gray-500 dark:text-gray-400">{{ $siswa->nis }}</span>
                                                        </div>

                                                        <div class="space-y-2">
                                                            <input type="hidden" name="siswa_absensi[{{ $siswa->id }}][siswa_id]" value="{{ $siswa->id }}">
                                                            <select name="siswa_absensi[{{ $siswa->id }}][status_kehadiran]" 
                                                                    class="w-full text-sm rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                                                                    required>
                                                                <option value="hadir" selected>Hadir</option>
                                                                <option value="izin">Izin</option>
                                                                <option value="sakit">Sakit</option>
                                                                <option value="alpa">Alpa</option>
                                                            </select>

                                                            <input type="text" 
                                                                   name="siswa_absensi[{{ $siswa->id }}][keterangan]" 
                                                                   class="w-full text-sm rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white"
                                                                   placeholder="Keterangan (opsional)">
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="flex justify-between items-center pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <div class="flex space-x-2">
                                                <button type="button" 
                                                        onclick="setAllStatus('hadir')"
                                                        class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                    <i class="fas fa-check mr-2"></i>
                                                    Semua Hadir
                                                </button>
                                                <button type="button" 
                                                        onclick="setAllStatus('izin')"
                                                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                    <i class="fas fa-calendar-check mr-2"></i>
                                                    Semua Izin
                                                </button>
                                            </div>
                                            <button type="submit" 
                                                    class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                <i class="fas fa-save mr-2"></i>
                                                Simpan Absensi
                                            </button>
                                        </div>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

<script>
function setAllStatus(status) {
    const selects = document.querySelectorAll('select[name^="siswa_absensi"]');
    selects.forEach(select => {
        select.value = status;
    });
}
</script>
@endsection
