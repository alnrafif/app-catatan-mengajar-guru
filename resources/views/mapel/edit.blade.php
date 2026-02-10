@extends('layouts.app')

@section('title', 'Edit Mata Pelajaran')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Mata Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-400">Edit data mata pelajaran: {{ $mapel->nama_mapel }}</p>
        </div>

        <a href="{{ route('mapel.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('mapel.update', $mapel) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="kode_mapel" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Kode Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="kode_mapel" 
                               name="kode_mapel" 
                               value="{{ $mapel->kode_mapel }}"
                               required
                               maxlength="10"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: MTK"
                               readonly>
                        @error('kode_mapel')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kode tidak dapat diubah</p>
                </div>

                <div>
                    <label for="nama_mapel" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Mata Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-book text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="nama_mapel" 
                               name="nama_mapel" 
                               value="{{ old('nama_mapel', $mapel->nama_mapel) }}"
                               required
                               maxlength="100"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: Matematika">
                        @error('nama_mapel')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="tingkat" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tingkat <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-layer-group text-gray-400"></i>
                        </div>
                        <select id="tingkat" 
                                name="tingkat" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Tingkat</option>
                            <option value="10" {{ old('tingkat', $mapel->tingkat) == '10' ? 'selected' : '' }}>10 (Sepuluh)</option>
                            <option value="11" {{ old('tingkat', $mapel->tingkat) == '11' ? 'selected' : '' }}>11 (Sebelas)</option>
                            <option value="12" {{ old('tingkat', $mapel->tingkat) == '12' ? 'selected' : '' }}>12 (Dua Belas)</option>
                            <option value="semua" {{ old('tingkat', $mapel->tingkat) == 'semua' ? 'selected' : '' }}>Semua Tingkat</option>
                        </select>
                        @error('tingkat')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="jurusan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jurusan
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-graduation-cap text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="jurusan" 
                               name="jurusan" 
                               value="{{ old('jurusan', $mapel->jurusan) }}"
                               maxlength="50"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: IPA, IPS, RPL (kosongkan jika untuk semua jurusan)">
                        @error('jurusan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="jam_pelajaran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jam Pelajaran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-clock text-gray-400"></i>
                        </div>
                        <input type="number" 
                               id="jam_pelajaran" 
                               name="jam_pelajaran" 
                               value="{{ old('jam_pelajaran', $mapel->jam_pelajaran) }}"
                               required
                               min="1"
                               max="10"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Jumlah jam per minggu">
                        @error('jam_pelajaran')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="jenis" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jenis <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-tag text-gray-400"></i>
                        </div>
                        <select id="jenis" 
                                name="jenis" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Jenis</option>
                            <option value="wajib" {{ old('jenis', $mapel->jenis) == 'wajib' ? 'selected' : '' }}>Wajib</option>
                            <option value="peminatan" {{ old('jenis', $mapel->jenis) == 'peminatan' ? 'selected' : '' }}>Peminatan</option>
                            <option value="lintas_minat" {{ old('jenis', $mapel->jenis) == 'lintas_minat' ? 'selected' : '' }}>Lintas Minat</option>
                        </select>
                        @error('jenis')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div>
                <label for="kelompok" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Kelompok / Bidang Studi
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-folder text-gray-400"></i>
                    </div>
                    <input type="text" 
                           id="kelompok" 
                           name="kelompok" 
                           value="{{ old('kelompok', $mapel->kelompok) }}"
                           maxlength="50"
                           class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Contoh: Matematika, Bahasa, Sains (untuk matching dengan guru)">
                    @error('kelompok')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Digunakan untuk matching dengan bidang studi guru
                </p>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('mapel.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-white rounded-lg font-medium hover:bg-gray-400 dark:hover:bg-gray-600 transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
