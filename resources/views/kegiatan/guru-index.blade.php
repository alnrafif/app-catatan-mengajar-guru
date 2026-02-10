@extends('layouts.app')

@section('title', 'Kegiatan Mengajar')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Kegiatan Mengajar</h1>
                <p class="text-gray-600 dark:text-gray-400 mt-1">Kelola kegiatan mengajar untuk jadwal hari ini</p>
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
                    <a href="{{ route('kegiatan.history') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Lihat Riwayat Kegiatan
                    </a>
                </div>
            @else

                <div class="space-y-6">
                    @foreach($jadwalHariIni as $jadwal)
                        @php
                            $kegiatan = $kegiatanHariIni->get($jadwal->id);
                        @endphp

                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">

                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 px-6 py-4 border-b border-blue-200 dark:border-blue-800">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-book text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel }}</h3>
                                            <div class="flex items-center text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                                <i class="fas fa-school ml-3 mr-1"></i>
                                                {{ $jadwal->kelas->nama_kelas }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        @if($kegiatan)
                                            <span class="inline-flex items-center px-3 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded-full text-sm font-medium">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                Sudah Diisi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 rounded-full text-sm font-medium">
                                                <i class="fas fa-exclamation-circle mr-1"></i>
                                                Belum Diisi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                @if($kegiatan)

                                    <div class="space-y-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Topik</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <p class="text-gray-900 dark:text-white">{{ $kegiatan->topik }}</p>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ $kegiatan->deskripsi }}</p>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Metode Mengajar</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <p class="text-gray-900 dark:text-white">{{ $kegiatan->metode_mengajar }}</p>
                                            </div>
                                        </div>

                                        @if($kegiatan->media_pembelajaran)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Media Pembelajaran</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <p class="text-gray-900 dark:text-white">{{ $kegiatan->media_pembelajaran }}</p>
                                            </div>
                                        </div>
                                        @endif

                                        @if($kegiatan->evaluasi)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Evaluasi</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <p class="text-gray-900 dark:text-white">{{ $kegiatan->evaluasi }}</p>
                                            </div>
                                        </div>
                                        @endif

                                        @if($kegiatan->file_attachment)
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">File Lampiran</label>
                                            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                                                <a href="{{ asset('storage/' . $kegiatan->file_attachment) }}" 
                                                   target="_blank" 
                                                   class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                                    <i class="fas fa-download mr-2"></i>
                                                    Download File
                                                </a>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                                            @if(Carbon\Carbon::parse($kegiatan->created_at)->diffInHours(now()) < 24)
                                                <a href="{{ route('kegiatan.edit', $kegiatan->id) }}" 
                                                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                    <i class="fas fa-edit mr-2"></i>
                                                    Edit
                                                </a>

                                                <form method="POST" action="{{ route('kegiatan.destroy', $kegiatan->id) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-md transition duration-150 ease-in-out"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                                        <i class="fas fa-trash mr-2"></i>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-300 font-medium rounded-md cursor-not-allowed">
                                                    <i class="fas fa-lock mr-2"></i>
                                                    Batas Waktu Habis (24 jam)
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @else

                                    <form method="POST" action="{{ route('kegiatan.store') }}" class="space-y-4">
                                        @csrf
                                        <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">

                                        <div>
                                            <label for="topik_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Topik <span class="text-red-500">*</span></label>
                                            <input type="text" 
                                                   id="topik_{{ $jadwal->id }}" 
                                                   name="topik" 
                                                   required
                                                   class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                                   placeholder="Masukkan topik pembelajaran">
                                        </div>

                                        <div>
                                            <label for="deskripsi_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi <span class="text-red-500">*</span></label>
                                            <textarea id="deskripsi_{{ $jadwal->id }}" 
                                                      name="deskripsi" 
                                                      rows="4" 
                                                      required
                                                      class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                                      placeholder="Deskripsikan kegiatan pembelajaran yang dilakukan"></textarea>
                                        </div>

                                        <div>
                                            <label for="metode_mengajar_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 mb-1">Metode Mengajar <span class="text-red-500">*</span></label>
                                            <input type="text" 
                                                   id="metode_mengajar_{{ $jadwal->id }}" 
                                                   name="metode_mengajar" 
                                                   required
                                                   class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                                   placeholder="Contoh: Ceramah, Diskusi, Praktikum">
                                        </div>

                                        <div>
                                            <label for="media_pembelajaran_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Media Pembelajaran</label>
                                            <input type="text" 
                                                   id="media_pembelajaran_{{ $jadwal->id }}" 
                                                   name="media_pembelajaran" 
                                                   class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                                   placeholder="Contoh: LCD, Whiteboard, Projector">
                                        </div>

                                        <div>
                                            <label for="evaluasi_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Evaluasi</label>
                                            <textarea id="evaluasi_{{ $jadwal->id }}" 
                                                      name="evaluasi" 
                                                      rows="3" 
                                                      class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm"
                                                      placeholder="Contoh: Quiz, Tugas, Presentasi"></textarea>
                                        </div>

                                        <div>
                                            <label for="file_attachment_{{ $jadwal->id }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">File Lampiran</label>
                                            <input type="file" 
                                                   id="file_attachment_{{ $jadwal->id }}" 
                                                   name="file_attachment" 
                                                   accept=".pdf,.doc,.docx"
                                                   class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white sm:text-sm">
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Format yang didukung: PDF, DOC, DOCX (Maks. 2MB)</p>
                                        </div>

                                        <div class="flex justify-end pt-4 border-t border-gray-200 dark:border-gray-700">
                                            <button type="submit" 
                                                    class="inline-flex items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                                <i class="fas fa-save mr-2"></i>
                                                Simpan Kegiatan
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
@endsection
