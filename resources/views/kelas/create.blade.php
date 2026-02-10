@extends('layouts.app')

@section('title', 'Tambah Kelas')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Tambah Kelas</h1>
            <p class="text-gray-600 dark:text-gray-400">Formulir penambahan data kelas baru</p>
        </div>

        <a href="{{ route('kelas.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('kelas.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="kode_kelas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Kode Kelas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-hashtag text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="kode_kelas" 
                               name="kode_kelas" 
                               value="{{ old('kode_kelas') }}"
                               required
                               maxlength="10"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: XIPA1">
                        @error('kode_kelas')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="nama_kelas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Nama Kelas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-school text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="nama_kelas" 
                               name="nama_kelas" 
                               value="{{ old('nama_kelas') }}"
                               required
                               maxlength="50"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: X IPA 1">
                        @error('nama_kelas')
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
                            <option value="10" {{ old('tingkat') == '10' ? 'selected' : '' }}>X (Sepuluh)</option>
                            <option value="11" {{ old('tingkat') == '11' ? 'selected' : '' }}>XI (Sebelas)</option>
                            <option value="12" {{ old('tingkat') == '12' ? 'selected' : '' }}>XII (Dua Belas)</option>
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
                        Jurusan <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-graduation-cap text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="jurusan" 
                               name="jurusan" 
                               value="{{ old('jurusan') }}"
                               required
                               maxlength="50"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Contoh: IPA, IPS, TKJ">
                        @error('jurusan')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Contoh: IPA, IPS, Bahasa, TKJ, Multimedia
                    </p>
                </div>

                <div>
                    <label for="kapasitas" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Kapasitas <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-users text-gray-400"></i>
                        </div>
                        <input type="number" 
                               id="kapasitas" 
                               name="kapasitas" 
                               value="{{ old('kapasitas', 36) }}"
                               required
                               min="1"
                               max="50"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Jumlah maksimal siswa">
                        @error('kapasitas')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Maksimal 50 siswa per kelas
                    </p>
                </div>

                <div>
                    <label for="guru_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Wali Kelas
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user-tie text-gray-400"></i>
                        </div>
                        <select id="guru_id" 
                                name="guru_id" 
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Wali Kelas (Opsional)</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} - {{ $guru->nip }}
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        Hanya guru yang statusnya aktif
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-1 gap-6">

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" 
                                   name="status" 
                                   value="aktif" 
                                   {{ old('status', 'aktif') == 'aktif' ? 'checked' : '' }}
                                   required
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                <i class="fas fa-check-circle text-green-500 mr-1"></i>
                                Aktif
                            </span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" 
                                   name="status" 
                                   value="non-aktif" 
                                   {{ old('status') == 'non-aktif' ? 'checked' : '' }}
                                   required
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600">
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">
                                <i class="fas fa-times-circle text-red-500 mr-1"></i>
                                Non-Aktif
                            </span>
                        </label>
                    </div>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('kelas.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg font-medium transition-colors duration-200">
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

@push('scripts')
<script>
// Auto-generate kode kelas based on tingkat and jurusan
document.addEventListener('DOMContentLoaded', function() {
    const tingkatSelect = document.getElementById('tingkat');
    const jurusanInput = document.getElementById('jurusan');
    const kodeKelasInput = document.getElementById('kode_kelas');
    const namaKelasInput = document.getElementById('nama_kelas');

    function generateKodeKelas() {
        const tingkat = tingkatSelect.value;
        const jurusan = jurusanInput.value.toUpperCase().replace(/\s+/g, '');

        if (tingkat && jurusan) {
            const kode = tingkat + jurusan;
            kodeKelasInput.value = kode;

            // Auto-generate nama kelas
            namaKelasInput.value = tingkat + ' ' + jurusanInput.value;
        }
    }

    tingkatSelect.addEventListener('change', generateKodeKelas);
    jurusanInput.addEventListener('input', generateKodeKelas);
});
</script>
@endpush
@endsection
