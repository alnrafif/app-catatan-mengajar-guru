@extends('layouts.app')

@section('title', 'Edit Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Data Guru</h1>
                <p class="text-gray-600 dark:text-gray-400">Perbarui informasi guru: {{ $guru->nama }}</p>
            </div>
            <a href="{{ route('guru.show', $guru) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">
                <i class="fas fa-arrow-left mr-2"></i>Kembali ke Detail
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('guru.update', $guru) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-8">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Foto Profil Saat Ini
                </label>
                <div class="flex items-center">
                    @if($guru->foto)
                        <div class="relative">
                            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" 
                                 class="w-24 h-24 rounded-lg object-cover border-2 border-gray-300">
                            <button type="button" onclick="removePhoto()" 
                                    class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white rounded-full flex items-center justify-center hover:bg-red-600">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </div>
                        <input type="hidden" name="remove_photo" id="removePhotoInput" value="0">
                    @else
                        <div class="w-24 h-24 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center bg-gray-50">
                            <i class="fas fa-user text-gray-400 text-2xl"></i>
                        </div>
                    @endif
                    <div class="ml-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $guru->foto ? 'Klik tombol X untuk menghapus foto' : 'Belum ada foto profil' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                        <i class="fas fa-id-card mr-2"></i>
                        Identitas Dasar
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                NIP
                            </label>
                            <input type="text" value="{{ $guru->nip }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4"
                                   readonly>
                            <p class="mt-1 text-sm text-gray-500">NIP tidak dapat diubah</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama" value="{{ old('nama', $guru->nama) }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama') border-red-500 @enderror"
                                   placeholder="Masukkan nama lengkap" required>
                            @error('nama')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Jenis Kelamin <span class="text-red-500">*</span>
                            </label>
                            <div class="flex space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="jenis_kelamin" value="L" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'checked' : '' }} 
                                           class="text-blue-600 focus:ring-blue-500" required>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Laki-laki</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="jenis_kelamin" value="P" {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'checked' : '' }} 
                                           class="text-blue-600 focus:ring-blue-500" required>
                                    <span class="ml-2 text-gray-700 dark:text-gray-300">Perempuan</span>
                                </label>
                            </div>
                            @error('jenis_kelamin')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Lahir <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $guru->tanggal_lahir->format('Y-m-d')) }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_lahir') border-red-500 @enderror"
                                   required>
                            @error('tanggal_lahir')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                        <i class="fas fa-address-book mr-2"></i>
                        Kontak & Alamat
                    </h3>
                    
                    <div class="space-y-6">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea name="alamat" rows="3" 
                                      class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alamat') border-red-500 @enderror"
                                      placeholder="Masukkan alamat lengkap" required>{{ old('alamat', $guru->alamat) }}</textarea>
                            @error('alamat')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Nomor Telepon <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="telepon" value="{{ old('telepon', $guru->telepon) }}" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('telepon') border-red-500 @enderror"
                                       placeholder="Contoh: 081234567890" required>
                                @error('telepon')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input type="email" name="email" value="{{ old('email', $guru->email) }}" 
                                       class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-500 @enderror"
                                       placeholder="Contoh: guru@sekolah.dev" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                        <i class="fas fa-briefcase mr-2"></i>
                        Profesi & Status
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Gelar Akademik
                            </label>
                            <input type="text" name="gelar" value="{{ old('gelar', $guru->gelar) }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('gelar') border-red-500 @enderror"
                                   placeholder="Contoh: S.Pd., M.Pd.">
                            @error('gelar')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Bidang Studi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="bidang_studi" value="{{ old('bidang_studi', $guru->bidang_studi) }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('bidang_studi') border-red-500 @enderror"
                                   placeholder="Contoh: Matematika, Bahasa Indonesia" required>
                            @error('bidang_studi')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror" required>
                                <option value="">Pilih Status</option>
                                <option value="aktif" {{ old('status', $guru->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="non-aktif" {{ old('status', $guru->status) == 'non-aktif' ? 'selected' : '' }}>Non-Aktif</option>
                                <option value="cuti" {{ old('status', $guru->status) == 'cuti' ? 'selected' : '' }}>Cuti</option>
                            </select>
                            @error('status')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Tanggal Bergabung <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_bergabung" value="{{ old('tanggal_bergabung', $guru->tanggal_bergabung->format('Y-m-d')) }}" 
                                   class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-3 px-4 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_bergabung') border-red-500 @enderror"
                                   required>
                            @error('tanggal_bergabung')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div>
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                        <i class="fas fa-camera mr-2"></i>
                        Ganti Foto Profil
                    </h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Upload Foto Baru (Opsional)
                        </label>
                        <div class="mt-1 flex items-center">
                            <div class="relative">
                                <div class="w-32 h-32 rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center overflow-hidden bg-gray-50 dark:bg-gray-700">
                                    <img id="previewImage" src="" alt="" class="hidden w-full h-full object-cover">
                                    <div id="placeholder" class="text-center p-4">
                                        <i class="fas fa-upload text-gray-400 text-3xl mb-2"></i>
                                        <p class="text-xs text-gray-500">Upload Baru</p>
                                    </div>
                                </div>
                                <input type="file" name="foto" id="fotoInput" 
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                                       accept="image/*">
                            </div>
                            <div class="ml-4">
                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                    Upload foto baru (max 2MB)<br>
                                    Format: JPG, PNG, JPEG
                                </p>
                                <button type="button" onclick="document.getElementById('fotoInput').click()" 
                                        class="mt-2 inline-flex items-center px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600">
                                    <i class="fas fa-upload mr-2"></i>Pilih File
                                </button>
                            </div>
                        </div>
                        @error('foto')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-200 dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            <i class="fas fa-info-circle mr-1"></i>
                            Data terakhir diperbarui: {{ $guru->updated_at->diffForHumans() }}
                        </p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('guru.show', $guru) }}" class="px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Remove photo function
function removePhoto() {
    document.getElementById('removePhotoInput').value = '1';
    document.querySelector('button[onclick="removePhoto()"]').parentElement.innerHTML = `
        <div class="w-24 h-24 rounded-lg border-2 border-dashed border-gray-300 flex items-center justify-center bg-gray-50">
            <i class="fas fa-user text-gray-400 text-2xl"></i>
        </div>
    `;
    showNotification('Foto akan dihapus setelah menyimpan perubahan', 'warning');
}

// Preview image upload
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('previewImage');
    const placeholder = document.getElementById('placeholder');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(file);
        
        // Reset remove photo if new photo is uploaded
        document.getElementById('removePhotoInput').value = '0';
    } else {
        preview.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
});

// Form validation
document.querySelector('form').addEventListener('submit', function(e) {
    const requiredFields = this.querySelectorAll('[required]');
    let valid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('border-red-500');
            valid = false;
        } else {
            field.classList.remove('border-red-500');
        }
    });
    
    if (!valid) {
        e.preventDefault();
        showNotification('Harap isi semua field yang wajib diisi!', 'error');
    }
});
</script>
@endpush
@endsection