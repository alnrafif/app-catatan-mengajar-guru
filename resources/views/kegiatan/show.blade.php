@extends('layouts.app')

@section('title')
Detail Kegiatan Mengajar
@endsection

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('kegiatan.index') }}" class="mr-4 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Detail Kegiatan Mengajar</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    Informasi lengkap mengenai kegiatan pembelajaran
                </p>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium 
                @if($kegiatan->status_kehadiran == 'hadir') bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-400
                @elseif($kegiatan->status_kehadiran == 'izin') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400
                @elseif($kegiatan->status_kehadiran == 'sakit') bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-400
                @else bg-rose-100 text-rose-800 dark:bg-rose-900/30 dark:text-rose-400 @endif">
                {{ ucfirst($kegiatan->status_kehadiran ?? 'Belum ditentukan') }}
            </span>
        </div>
    </div>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-xl overflow-hidden border border-slate-200 dark:border-slate-700 mb-8">
                <div class="bg-gradient-to-r from-slate-50 to-gray-50 dark:from-slate-800 dark:to-gray-800 px-8 py-6 border-b border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                                <i class="fas fa-book-open text-white text-lg"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">{{ $kegiatan->mataPelajaran->nama_mapel }}</h2>
                                <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                                    <span class="font-medium">{{ $kegiatan->kelas->nama_kelas }}</span>
                                    <span class="mx-2">•</span>
                                    <span>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d F Y') }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-500 dark:text-slate-400">ID Kegiatan</p>
                            <p class="text-lg font-mono font-semibold text-slate-900 dark:text-slate-100">#{{ $kegiatan->id }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-8">

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <div class="text-center p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-user-tie text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">Guru</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $kegiatan->user->name }}</p>
                        </div>

                        <div class="text-center p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div class="w-10 h-10 bg-emerald-100 dark:bg-emerald-900/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-clock text-emerald-600 dark:text-emerald-400"></i>
                            </div>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">Waktu</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 font-mono">{{ $kegiatan->jam_mulai }} - {{ $kegiatan->jam_selesai }}</p>
                        </div>

                        @if($kegiatan->metode_mengajar)
                        <div class="text-center p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-chalkboard text-amber-600 dark:text-amber-400"></i>
                            </div>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">Metode</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $kegiatan->metode_mengajar }}</p>
                        </div>
                        @endif

                        <div class="text-center p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center mx-auto mb-3">
                                <i class="fas fa-calendar-check text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <p class="text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wide mb-1">Status</p>
                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ ucfirst($kegiatan->status_kehadiran) }}</p>
                        </div>
                    </div>

                    <div class="space-y-6">
                        @if($kegiatan->topik)
                        <div class="border-l-4 border-blue-500 pl-6">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-2">Topik Pembelajaran</h3>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ $kegiatan->topik }}</p>
                        </div>
                        @endif

                        <div class="border-l-4 border-emerald-500 pl-6">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-2">Deskripsi Kegiatan</h3>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $kegiatan->deskripsi }}</p>
                        </div>

                        @if($kegiatan->media_pembelajaran)
                        <div class="border-l-4 border-amber-500 pl-6">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-2">Media Pembelajaran</h3>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed">{{ $kegiatan->media_pembelajaran }}</p>
                        </div>
                        @endif

                        @if($kegiatan->evaluasi)
                        <div class="border-l-4 border-purple-500 pl-6">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-2">Evaluasi Pembelajaran</h3>
                            <p class="text-slate-700 dark:text-slate-300 leading-relaxed whitespace-pre-wrap">{{ $kegiatan->evaluasi }}</p>
                        </div>
                        @endif

                        @if($kegiatan->file_attachment)
                        <div class="border-l-4 border-rose-500 pl-6">
                            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-2">Dokumen Pendukung</h3>
                            <div class="flex items-center p-4 bg-slate-50 dark:bg-slate-700/30 rounded-lg border border-slate-200 dark:border-slate-600">
                                <div class="w-12 h-12 bg-rose-100 dark:bg-rose-900/30 rounded-lg flex items-center justify-center mr-4">
                                    <i class="fas fa-file-alt text-rose-600 dark:text-rose-400"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ basename($kegiatan->file_attachment) }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Dokumen lampiran</p>
                                </div>
                                <a href="{{ asset('storage/attachments/' . $kegiatan->file_attachment) }}" 
                                   target="_blank" 
                                   class="inline-flex items-center px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                    <i class="fas fa-download mr-2"></i>
                                    Unduh
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="text-sm text-slate-500 dark:text-slate-400">
                    <div class="flex items-center">
                        <i class="fas fa-clock mr-2"></i>
                        <span>
                            Dibuat: {{ $kegiatan->created_at->format('d F Y H:i') }}
                            @if($kegiatan->updated_at != $kegiatan->created_at)
                                • Diperbarui: {{ $kegiatan->updated_at->format('d F Y H:i') }}
                            @endif
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('kegiatan.index') }}" class="inline-flex items-center px-6 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-600 dark:hover:bg-slate-500 text-slate-800 dark:text-slate-200 font-medium rounded-lg transition-all duration-200 transform hover:scale-105">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'guru' && $kegiatan->user_id === Auth::id()))
                    @if(Carbon\Carbon::parse($kegiatan->created_at)->diffInHours(now()) < 24)
                    <a href="{{ route('kegiatan.edit', $kegiatan->id) }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <i class="fas fa-edit mr-2"></i>
                        Edit
                    </a>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
