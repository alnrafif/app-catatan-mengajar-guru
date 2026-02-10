@extends('layouts.app')

@section('title', 'Edit Profil')

@push('scripts')
<script>
// Definisikan fungsi sebelum DOM siap
window.handleAvatarPreview = function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('avatarPreview');
    const fileName = document.getElementById('fileName');
    const cancelBtn = document.getElementById('cancelFileBtn');

    console.log('Preview triggered, file:', file);
    console.log('Preview element:', preview);
    console.log('Preview element type:', preview ? preview.tagName : 'null');

    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            console.log('File loaded, creating preview');
            console.log('Preview element type:', preview.tagName);

            // Jika preview adalah img, update src
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
                console.log('Updated img src:', e.target.result);
            } else {
                // Jika preview adalah div, ganti dengan img
                preview.innerHTML = `<img src="${e.target.result}" alt="Avatar Preview" class="h-24 w-24 rounded-full object-cover ring-4 ring-gray-200 dark:ring-gray-700">`;
                console.log('Replaced div with img');
            }

            console.log('Preview updated');
        }
        reader.readAsDataURL(file);

        // Tampilkan nama file dan button batal
        if (fileName) {
            fileName.textContent = `File selected: ${file.name}`;
        }
        if (cancelBtn) {
            cancelBtn.classList.remove('hidden');
        }
        console.log('File name set:', file.name);
    } else {
        console.log('No file selected or preview element not found');
    }
};

// Fungsi untuk membatalkan pemilihan file
window.cancelFileSelection = function() {
    const fileInput = document.getElementById('avatarInput');
    const preview = document.getElementById('avatarPreview');
    const fileName = document.getElementById('fileName');
    const cancelBtn = document.getElementById('cancelFileBtn');

    // Reset file input
    if (fileInput) {
        fileInput.value = '';
    }

    // Reset preview ke avatar asli (refresh halaman untuk mengembalikan avatar database)
    // Reload halaman untuk mengembalikan avatar asli
    window.location.reload();

    console.log('File selection cancelled');
};

// Backup function
window.previewAvatarInput = function(event) {
    window.handleAvatarPreview(event);
};

console.log('Avatar preview functions loaded');

// Banner preview function
window.handleBannerPreview = function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('bannerPreview');
    const bannerFileName = document.getElementById('bannerFileName');
    const cancelBannerBtn = document.getElementById('cancelBannerBtn');

    console.log('Banner preview triggered, file:', file);

    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            console.log('Banner file loaded, creating preview');
            preview.style.backgroundImage = `url(${e.target.result})`;
            preview.style.backgroundSize = 'cover';
            preview.style.backgroundPosition = 'center';
            preview.style.backgroundRepeat = 'no-repeat';

            // Hide gradient overlay when image is loaded
            const gradientOverlay = preview.querySelector('.gradient-overlay');
            if (gradientOverlay) {
                gradientOverlay.style.display = 'none';
            }
        }
        reader.readAsDataURL(file);

        // Tampilkan nama file dan button batal
        if (bannerFileName) {
            bannerFileName.textContent = `File selected: ${file.name}`;
        }
        if (cancelBannerBtn) {
            cancelBannerBtn.classList.remove('hidden');
        }
        console.log('Banner file name set:', file.name);
    } else {
        console.log('No banner file selected or preview element not found');
    }
};

// Fungsi untuk membatalkan pemilihan banner
window.cancelBannerSelection = function() {
    const fileInput = document.getElementById('bannerInput');
    const preview = document.getElementById('bannerPreview');
    const bannerFileName = document.getElementById('bannerFileName');
    const cancelBannerBtn = document.getElementById('cancelBannerBtn');

    // Reset file input
    if (fileInput) {
        fileInput.value = '';
    }

    // Reset preview ke default gradient
    if (preview) {
        preview.style.backgroundImage = '';
        preview.style.backgroundSize = '';
        preview.style.backgroundPosition = '';
        preview.style.backgroundRepeat = '';

        // Show gradient overlay again
        const gradientOverlay = preview.querySelector('.gradient-overlay');
        if (gradientOverlay) {
            gradientOverlay.style.display = 'block';
        }
    }

    // Reset file name display
    if (bannerFileName) {
        bannerFileName.textContent = '';
    }
    if (cancelBannerBtn) {
        cancelBannerBtn.classList.add('hidden');
    }

    console.log('Banner file selection cancelled');
};
</script>
@endpush

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Profil</h1>
            <p class="text-gray-600 dark:text-gray-400">Kelola informasi profil dan password</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('users.profile') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke Profil
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-600 text-green-700 dark:text-green-200 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 border border-red-400 dark:border-red-600 text-red-700 dark:text-red-200 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Foto Profil</h3>

        <div class="flex items-center space-x-6">

            <div class="flex-shrink-0">
                <div class="relative group">
                    @if($user->role === 'guru' && isset($user->guru) && $user->guru->foto)
                        <img src="{{ asset('storage/' . $user->guru->foto) }}" 
                             alt="Avatar" 
                             class="h-24 w-24 rounded-full object-cover ring-4 ring-gray-200 dark:ring-gray-700"
                             id="avatarPreview">
                    @elseif($user->role === 'siswa' && isset($user->siswa) && $user->siswa->foto)
                        <img src="{{ asset('storage/' . $user->siswa->foto) }}" 
                             alt="Avatar" 
                             class="h-24 w-24 rounded-full object-cover ring-4 ring-gray-200 dark:ring-gray-700"
                             id="avatarPreview">
                    @elseif($user->role === 'admin' && $user->avatar)
                        <img src="{{ asset('storage/' . $user->avatar) }}" 
                             alt="Avatar" 
                             class="h-24 w-24 rounded-full object-cover ring-4 ring-gray-200 dark:ring-gray-700"
                             id="avatarPreview">
                    @else
                        <div class="h-24 w-24 rounded-full bg-gradient-to-r 
                            @if($user->role === 'admin') from-red-500 to-pink-600
                            @elseif($user->role === 'guru') from-purple-500 to-indigo-600
                            @else from-green-500 to-teal-600
                            @endif
                            flex items-center justify-center text-white text-2xl font-bold"
                            id="avatarPreview">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif

                    <div class="absolute inset-0 w-full h-full rounded-full bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
                         onclick="document.getElementById('avatarInput').click()">
                        <i class="fas fa-camera text-white text-lg"></i>
                    </div>

                    <input type="file" id="avatarInput" name="avatar" 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                           form="avatarForm"
                           accept="image/*"
                           onchange="handleAvatarPreview(event)">
                </div>
            </div>

            <div class="flex-1">
                <h4 class="text-md font-medium text-gray-900 dark:text-white mb-2">Upload Foto Profil</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    Upload foto profil untuk personalisasi akun Anda. Format yang didukung: JPG, PNG, GIF. Maksimal ukuran: 2MB.
                </p>

                <form id="avatarForm" action="{{ route('profile.upload-avatar') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('POST')

                    <div>
                        <span id="fileName" class="text-sm text-gray-600 dark:text-gray-400"></span>

                        <button type="button" id="cancelFileBtn" 
                                class="ml-3 inline-flex items-center px-3 py-1 bg-gray-500 hover:bg-gray-600 text-white text-sm rounded-lg transition-colors duration-200 hidden"
                                onclick="cancelFileSelection()">
                            <i class="fas fa-times mr-1"></i>
                            Batal
                        </button>
                    </div>

                    @error('avatar')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror

                    <div class="flex space-x-3">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Upload Avatar
                        </button>

                        @if(($user->role === 'guru' && isset($user->guru) && $user->guru->foto) || 
                            ($user->role === 'siswa' && isset($user->siswa) && $user->siswa->foto) || 
                            ($user->role === 'admin' && $user->avatar))
                            <form action="{{ route('profile.remove-avatar') }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil?')"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                                    <i class="fas fa-trash mr-2"></i>
                                    Hapus Avatar
                                </button>
                            </form>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Banner Profil</h3>

        <div class="space-y-4">

            <div class="relative group">
                <div id="bannerPreview" 
                     class="relative h-32 bg-gradient-to-r from-red-500 to-pink-600 rounded-lg overflow-hidden"
                     style="@if($user->banner) background-image: url('{{ asset('storage/' . $user->banner) }}'); background-size: cover; background-position: center; background-repeat: no-repeat; @endif">

                    @if(!$user->banner)
                    <div class="gradient-overlay absolute inset-0 bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                        <div class="text-center text-white">
                            <i class="fas fa-image text-3xl mb-2"></i>
                            <p class="text-sm font-medium">Banner Profil</p>
                            <p class="text-xs opacity-75">Klik untuk mengubah banner</p>
                        </div>
                    </div>
                    @endif

                    <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer"
                         onclick="document.getElementById('bannerInput').click()">
                        <div class="text-center text-white">
                            <i class="fas fa-camera text-2xl mb-2"></i>
                            <p class="text-sm font-medium">Ganti Banner</p>
                        </div>
                    </div>

                    <input type="file" id="bannerInput" name="banner" 
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                           form="bannerForm"
                           accept="image/*,.gif"
                           onchange="handleBannerPreview(event)">
                </div>
            </div>

            <div>
                <h4 class="text-md font-medium text-gray-900 dark:text-white mb-2">Upload Banner Profil</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                    Upload banner untuk personalisasi profil Anda. Format yang didukung: JPG, PNG, GIF. Maksimal ukuran: 5MB. Ukuran ideal: 1200x400px.
                </p>

                <form id="bannerForm" action="{{ route('profile.upload-banner') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('POST')

                    <div>
                        <span id="bannerFileName" class="text-sm text-gray-600 dark:text-gray-400"></span>

                        <button type="button" id="cancelBannerBtn" 
                                class="ml-3 inline-flex items-center px-3 py-1 bg-gray-500 hover:bg-gray-600 text-white text-sm rounded-lg transition-colors duration-200 hidden"
                                onclick="cancelBannerSelection()">
                            <i class="fas fa-times mr-1"></i>
                            Batal
                        </button>
                    </div>

                    @error('banner')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror

                    <div class="flex space-x-3">
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Upload Banner
                        </button>

                        @if($user->banner)
                            <form action="{{ route('profile.remove-banner') }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus banner profil?')"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                                    <i class="fas fa-trash mr-2"></i>
                                    Hapus Banner
                                </button>
                            </form>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi Profil</h3>

        <div class="max-w-xl">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ubah Password</h3>

        <div class="max-w-xl">
            @include('profile.partials.update-password-form')
        </div>
    </div>

    @if(auth()->user()->role !== 'admin')
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Hapus Akun</h3>

        <div class="max-w-xl">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
    @endif
</div>
@endsection
