@extends('layouts.app')

@section('title')
Edit Kegiatan Mengajar
@endsection

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <a href="{{ route('kegiatan.index') }}" class="mr-4 text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                <i class="fas fa-arrow-left text-xl"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Kegiatan Mengajar</h1>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    @if(Auth::user()->role === 'admin')
                        Kelola detail kegiatan mengajar
                    @else
                        Perbarui kegiatan pembelajaran Anda
                    @endif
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

            @if(Auth::user()->role === 'guru')
            <div class="bg-gradient-to-r from-slate-50 to-gray-50 dark:from-slate-900/20 dark:to-gray-900/20 rounded-xl p-6 mb-8 border border-slate-200 dark:border-slate-700 shadow-sm">
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                        <i class="fas fa-book-open text-white text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-slate-900 dark:text-slate-100 text-lg">{{ $kegiatan->mataPelajaran->nama_mapel }}</h3>
                        <p class="text-sm text-slate-600 dark:text-slate-400 mt-1">
                            <span class="font-medium">{{ $kegiatan->kelas->nama_kelas }}</span>
                            <span class="mx-2">•</span>
                            <span>{{ \Carbon\Carbon::parse($kegiatan->tanggal)->format('d F Y') }}</span>
                            <span class="mx-2">•</span>
                            <span class="font-mono">{{ $kegiatan->jam_mulai }} - {{ $kegiatan->jam_selesai }}</span>
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <div class="bg-white dark:bg-slate-800 rounded-xl shadow-xl overflow-hidden border border-slate-200 dark:border-slate-700">

                <div class="bg-gradient-to-r from-slate-50 to-gray-50 dark:from-slate-800 dark:to-gray-800 px-8 py-6 border-b border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100 flex items-center">
                            <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-edit text-blue-600 dark:text-blue-400 text-sm"></i>
                            </div>
                            Form Edit Kegiatan
                        </h2>
                        <div class="text-sm text-slate-500 dark:text-slate-400">
                            ID: #{{ $kegiatan->id }}
                        </div>
                    </div>
                </div>

                <form method="POST" action="{{ route('kegiatan.update', $kegiatan->id) }}" class="p-8 space-y-8" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if(Auth::user()->role === 'admin')
                    <div class="space-y-6 pb-8 border-b border-slate-200 dark:border-slate-700">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-amber-100 dark:bg-amber-900/30 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-cog text-amber-600 dark:text-amber-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100">Informasi Jadwal</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label for="kelas_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Kelas</label>
                                <select id="kelas_id" name="kelas_id" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                    <option value="">Pilih Kelas</option>
                                    @foreach($kelas as $k)
                                        <option value="{{ $k->id }}" {{ $kegiatan->kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                                @error('kelas_id')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="mata_pelajaran_id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Mata Pelajaran</label>
                                <select id="mata_pelajaran_id" name="mata_pelajaran_id" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                    <option value="">Pilih Mata Pelajaran</option>
                                    @foreach($mataPelajaran as $mp)
                                        <option value="{{ $mp->id }}" {{ $kegiatan->mata_pelajaran_id == $mp->id ? 'selected' : '' }}>{{ $mp->nama_mapel }}</option>
                                    @endforeach
                                </select>
                                @error('mata_pelajaran_id')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="tanggal" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Tanggal</label>
                                <input type="date" id="tanggal" name="tanggal" value="{{ $kegiatan->tanggal->format('Y-m-d') }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                @error('tanggal')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="jam_mulai" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jam Mulai</label>
                                <input type="time" id="jam_mulai" name="jam_mulai" value="{{ $kegiatan->jam_mulai }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                @error('jam_mulai')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="jam_selesai" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jam Selesai</label>
                                <input type="time" id="jam_selesai" name="jam_selesai" value="{{ $kegiatan->jam_selesai }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                @error('jam_selesai')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="topik" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Topik Pembelajaran</label>
                            <input type="text" id="topik" name="topik" value="{{ $kegiatan->topik }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required placeholder="Masukkan topik pembelajaran">
                            @error('topik')
                                <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    @else

                    <input type="hidden" name="kelas_id" value="{{ $kegiatan->kelas_id }}">
                    <input type="hidden" name="mata_pelajaran_id" value="{{ $kegiatan->mata_pelajaran_id }}">
                    <input type="hidden" name="tanggal" value="{{ $kegiatan->tanggal->format('Y-m-d') }}">
                    <input type="hidden" name="jam_mulai" value="{{ $kegiatan->jam_mulai }}">
                    <input type="hidden" name="jam_selesai" value="{{ $kegiatan->jam_selesai }}">
                    <input type="hidden" name="topik" value="{{ $kegiatan->topik }}">
                    @endif

                    <div class="space-y-6">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-chalkboard-teacher text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <h3 class="text-lg font-medium text-slate-900 dark:text-slate-100">Detail Kegiatan Pembelajaran</h3>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="status_kehadiran" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Status Kehadiran</label>
                                <select id="status_kehadiran" name="status_kehadiran" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required>
                                    <option value="">Pilih Status</option>
                                    <option value="hadir" {{ $kegiatan->status_kehadiran == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                    <option value="izin" {{ $kegiatan->status_kehadiran == 'izin' ? 'selected' : '' }}>Izin</option>
                                    <option value="sakit" {{ $kegiatan->status_kehadiran == 'sakit' ? 'selected' : '' }}>Sakit</option>
                                    <option value="alpha" {{ $kegiatan->status_kehadiran == 'alpha' ? 'selected' : '' }}>Alpha</option>
                                </select>
                                @error('status_kehadiran')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="metode_mengajar" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Metode Mengajar</label>
                                <input type="text" id="metode_mengajar" name="metode_mengajar" value="{{ $kegiatan->metode_mengajar }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" required placeholder="Contoh: Ceramah, Diskusi, Praktikum">
                                @error('metode_mengajar')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="deskripsi" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Deskripsi Kegiatan</label>
                            <textarea id="deskripsi" name="deskripsi" rows="5" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200 resize-none" required placeholder="Deskripsikan kegiatan pembelajaran yang dilakukan...">{{ $kegiatan->deskripsi }}</textarea>
                            @error('deskripsi')
                                <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="media_pembelajaran" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Media Pembelajaran</label>
                                <input type="text" id="media_pembelajaran" name="media_pembelajaran" value="{{ $kegiatan->media_pembelajaran }}" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200" placeholder="Contoh: LCD, Whiteboard, Projector">
                                @error('media_pembelajaran')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="evaluasi" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Evaluasi Pembelajaran</label>
                                <textarea id="evaluasi" name="evaluasi" rows="4" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white transition-all duration-200 resize-none" placeholder="Contoh: Quiz, Tugas, Presentasi">{{ $kegiatan->evaluasi }}</textarea>
                                @error('evaluasi')
                                    <p class="text-sm text-red-600 dark:text-red-400 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-4 p-6 bg-slate-50 dark:bg-slate-700/30 rounded-xl border border-slate-200 dark:border-slate-600">
                            <label for="file_attachment" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Dokumen Pendukung</label>
                            <div class="space-y-3">
                                <input type="file" id="file_attachment" name="file_attachment" class="w-full px-4 py-3 rounded-lg border-slate-300 dark:border-slate-600 shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 dark:bg-slate-700 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 dark:file:bg-blue-900/30 dark:file:text-blue-400 hover:file:bg-blue-100 transition-all duration-200" accept=".pdf,.doc,.docx">
                                @error('file_attachment')
                                    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror

                                @if($kegiatan->file_attachment)
                                    <div class="flex items-center justify-between p-4 bg-white dark:bg-slate-600 rounded-lg border border-slate-200 dark:border-slate-500">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-file-alt text-blue-600 dark:text-blue-400"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-slate-900 dark:text-slate-100">{{ basename($kegiatan->file_attachment) }}</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">Dokumen saat ini</p>
                                            </div>
                                        </div>
                                        <a href="{{ asset('storage/' . $kegiatan->file_attachment) }}" target="_blank" class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                                            <i class="fas fa-download mr-2"></i>
                                            Unduh
                                        </a>
                                    </div>
                                @endif

                                <div class="flex items-start">
                                    <i class="fas fa-info-circle text-slate-400 mt-0.5 mr-2"></i>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">
                                        Format yang didukung: PDF, DOC, DOCX • Ukuran maksimal: 2MB
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-8 border-t border-slate-200 dark:border-slate-700">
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
                            <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="inline-flex items-center px-6 py-3 bg-slate-200 hover:bg-slate-300 dark:bg-slate-600 dark:hover:bg-slate-500 text-slate-800 dark:text-slate-200 font-medium rounded-lg transition-all duration-200 transform hover:scale-105">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium rounded-lg transition-all duration-200 transform hover:scale-105 shadow-lg hover:shadow-xl">
                                <i class="fas fa-save mr-2"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
