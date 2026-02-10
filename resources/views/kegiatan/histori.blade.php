@extends('layouts.app')

@section('title', 'Riwayat Kegiatan Mengajar')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Riwayat Kegiatan Mengajar</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">Lihat semua kegiatan mengajar yang telah Anda lakukan</p>
                </div>
                <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Kembali ke Kegiatan Hari Ini
                </a>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 mb-6">
                <form method="GET" action="{{ route('kegiatan.history') }}" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-64">
                        <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari</label>
                        <input type="text" 
                               id="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                               placeholder="Cari berdasarkan topik atau deskripsi">
                    </div>

                    <div class="min-w-48">
                        <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dari Tanggal</label>
                        <input type="date" 
                               id="tanggal_dari" 
                               name="tanggal_dari" 
                               value="{{ request('tanggal_dari') }}"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    <div class="min-w-48">
                        <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Sampai Tanggal</label>
                        <input type="date" 
                               id="tanggal_sampai" 
                               name="tanggal_sampai" 
                               value="{{ request('tanggal_sampai') }}"
                               class="block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-search mr-2"></i>
                            Cari
                        </button>
                        <a href="{{ route('kegiatan.history') }}" class="ml-2 inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-white font-medium rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            @if($kegiatans->count() > 0)
                <div class="space-y-4">
                    @foreach($kegiatans as $kegiatan)
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-200">

                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-4 border-b border-blue-200">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                                            <i class="fas fa-book text-white"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-gray-900">{{ $kegiatan->topik }}</h3>
                                            <div class="flex items-center text-sm text-gray-600 mt-1">
                                                <i class="fas fa-calendar mr-1"></i>
                                                {{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d F Y') }}
                                                <i class="fas fa-clock ml-3 mr-1"></i>
                                                {{ $kegiatan->jam_mulai }} - {{ $kegiatan->jam_selesai }}
                                                <i class="fas fa-school ml-3 mr-1"></i>
                                                {{ $kegiatan->kelas->nama_kelas }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                            {{ $kegiatan->mataPelajaran->nama_mapel }}
                                        </span>
                                        @if(Carbon\Carbon::parse($kegiatan->created_at)->diffInHours(now()) < 24)
                                            <span class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium">
                                                Bisa Diedit
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                                Terkunci
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Metode Mengajar</label>
                                        <p class="text-gray-900">{{ $kegiatan->metode_mengajar }}</p>
                                    </div>

                                    @if($kegiatan->media_pembelajaran)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Media Pembelajaran</label>
                                        <p class="text-gray-900">{{ $kegiatan->media_pembelajaran }}</p>
                                    </div>
                                    @endif
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                    <p class="text-gray-900 line-clamp-3">{{ Str::limit($kegiatan->deskripsi, 150) }}</p>
                                </div>

                                @if($kegiatan->file_attachment)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">File Lampiran</label>
                                    <a href="{{ asset('storage/' . $kegiatan->file_attachment) }}" 
                                       target="_blank" 
                                       class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                        <i class="fas fa-download mr-2"></i>
                                        Download File
                                    </a>
                                </div>
                                @endif

                                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                                    <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                                        <i class="fas fa-eye mr-2"></i>
                                        Detail
                                    </a>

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
                                        <span class="inline-flex items-center px-4 py-2 bg-gray-300 text-gray-600 font-medium rounded-md cursor-not-allowed">
                                            <i class="fas fa-lock mr-2"></i>
                                            Batas Waktu Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    <div class="flex items-center justify-between">
                        @if($kegiatans->hasPages())
                            <div class="text-sm text-gray-700">
                                Menampilkan {{ $kegiatans->firstItem() }} hingga {{ $kegiatans->lastItem() }} dari {{ $kegiatans->total() }} data
                            </div>
                            {{ $kegiatans->links() }}
                        @else
                            <div class="text-sm text-gray-700">
                                Total {{ $kegiatans->count() }} data kegiatan
                            </div>
                        @endif
                    </div>
                </div>
            @else

                <div class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Kegiatan</h3>
                    <p class="text-gray-500 mb-6">Anda belum memiliki kegiatan mengajar yang tersimpan.</p>
                    <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-plus mr-2"></i>
                        Mulai Kegiatan Baru
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
