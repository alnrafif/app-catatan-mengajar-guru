@extends('layouts.app')

@section('title', 'Edit Absensi - {{ $jadwal->mataPelajaran->nama_mapel }}')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Absensi</h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-1">Perbarui data kehadiran siswa</p>
                    </div>
                    <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6 mb-6">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-chalkboard-teacher text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel }}</h3>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            <i class="fas fa-clock mr-1"></i>
                            {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                            <i class="fas fa-school ml-3 mr-1"></i>
                            {{ $jadwal->kelas->nama_kelas }}
                            <i class="fas fa-calendar-day ml-3 mr-1"></i>
                            {{ \Carbon\Carbon::today()->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('absensi.update-by-jadwal', $jadwal->id) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 dark:from-indigo-900/20 dark:to-purple-900/20 px-6 py-4 border-b border-indigo-200 dark:border-indigo-800">
                        <h4 class="text-lg font-bold text-gray-900 dark:text-white">Daftar Kehadiran Siswa</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Perbarui status kehadiran untuk setiap siswa</p>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($allStudents as $siswa)
                                @php
                                    $absensi = $absensiList->get($siswa->id);
                                @endphp

                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
                                    <div class="flex items-center justify-between mb-3">
                                        <div>
                                            <h5 class="font-medium text-gray-900 dark:text-white">{{ $siswa->nama }}</h5>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $siswa->nis }}</p>
                                        </div>
                                        <div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-gray-600 dark:text-gray-300 text-xs"></i>
                                        </div>
                                    </div>

                                    <div class="space-y-3">
                                        <input type="hidden" name="siswa_absensi[{{ $siswa->id }}][siswa_id]" value="{{ $siswa->id }}">

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Status Kehadiran</label>
                                            <select name="siswa_absensi[{{ $siswa->id }}][status_kehadiran]" 
                                                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-800 dark:text-white text-sm">
                                                @foreach($statusKehadiran as $status)
                                                    <option value="{{ $status }}" {{ $absensi && $absensi->status_kehadiran == $status ? 'selected' : '' }}>
                                                        {{ ucfirst($status) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Keterangan</label>
                                            <textarea name="siswa_absensi[{{ $siswa->id }}][keterangan]" 
                                                      rows="2"
                                                      placeholder="Opsional: tambahkan keterangan..."
                                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-800 dark:text-white text-sm">{{ $absensi->keterangan ?? '' }}</textarea>
                                        </div>

                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Jam Masuk</label>
                                                <input type="time" 
                                                       name="siswa_absensi[{{ $siswa->id }}][jam_masuk]" 
                                                       value="{{ $absensi->jam_masuk ?? '' }}"
                                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-800 dark:text-white text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Jam Keluar</label>
                                                <input type="time" 
                                                       name="siswa_absensi[{{ $siswa->id }}][jam_keluar]" 
                                                       value="{{ $absensi->jam_keluar ?? '' }}"
                                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-800 dark:text-white text-sm">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('absensi.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
