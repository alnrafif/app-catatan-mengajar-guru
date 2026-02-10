@extends('layouts.app')

@section('title', 'Pengaturan Website')

@push('styles')
<style>
    :root {
        --color-primary-rgb: 59, 130, 246;
        --color-hover-rgb: 37, 99, 235;
        --color-light-rgb: 219, 234, 254;
        --color-dark-rgb: 29, 78, 216;
        --color-bg-rgb: 239, 246, 255;
        --font-scale: 1;
    }

    .theme-blue {
        --color-primary-rgb: 59, 130, 246;
        --color-hover-rgb: 37, 99, 235;
        --color-light-rgb: 219, 234, 254;
        --color-dark-rgb: 29, 78, 216;
        --color-bg-rgb: 239, 246, 255;
    }

    .theme-green {
        --color-primary-rgb: 34, 197, 94;
        --color-hover-rgb: 22, 163, 74;
        --color-light-rgb: 220, 252, 231;
        --color-dark-rgb: 21, 128, 61;
        --color-bg-rgb: 240, 253, 244;
    }

    .theme-purple {
        --color-primary-rgb: 168, 85, 247;
        --color-hover-rgb: 147, 51, 234;
        --color-light-rgb: 233, 213, 255;
        --color-dark-rgb: 126, 34, 206;
        --color-bg-rgb: 250, 245, 255;
    }

    .dynamic-primary {
        background-color: rgb(var(--color-primary-rgb));
    }

    .dynamic-primary:hover {
        background-color: rgb(var(--color-hover-rgb));
    }

    .dynamic-primary-text {
        color: rgb(var(--color-primary-rgb));
    }

    .dynamic-primary-text:hover {
        color: rgb(var(--color-hover-rgb));
    }

    .dynamic-primary-border {
        border-color: rgb(var(--color-primary-rgb));
    }

    .dynamic-primary-light {
        background-color: rgb(var(--color-light-rgb));
    }

    .dynamic-primary-bg {
        background-color: rgb(var(--color-bg-rgb));
    }

    .dynamic-ring:focus {
        --tw-ring-color: rgb(var(--color-primary-rgb));
    }

    /* Dark mode variants */
    .dark .dynamic-primary-text {
        color: rgb(var(--color-light-rgb));
    }

    .dark .dynamic-primary-text:hover {
        color: rgb(var(--color-bg-rgb));
    }

    .dark .dynamic-ring:focus {
        --tw-ring-color: rgb(var(--color-light-rgb));
    }
</style>
@endpush

@section('content')
    <style>
        .dark .bg-gray-100 {
            background-color: #18181b !important;
        }
    </style>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">

        <div class="inline-flex justify-start overflow-x-auto bg-gray-100 dark:bg-gray-700 rounded-full p-1 mb-8">
            <button onclick="showTab('main')" id="tab-main" class="tab-button active bg-white dark:bg-gray-600 shadow-sm rounded-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 font-normal hover:bg-gray-50 dark:hover:bg-gray-500 transition-all duration-200">
                <i class="fas fa-cog mr-2"></i>
                Pengaturan
            </button>
            <button onclick="showTab('appearance')" id="tab-appearance" class="tab-button bg-transparent dark:bg-transparent rounded-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 font-normal hover:bg-gray-50 dark:hover:bg-gray-500 transition-all duration-200">
                <i class="fas fa-palette mr-2"></i>
                Tampilan
            </button>
            <button onclick="showTab('roles')" id="tab-roles" class="tab-button bg-transparent dark:bg-transparent rounded-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 font-normal hover:bg-gray-50 dark:hover:bg-gray-500 transition-all duration-200">
                <i class="fas fa-shield-alt mr-2"></i>
                Akses Roles
            </button>
        </div>

        <form id="logoForm" action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PATCH')

            <div id="content-main" class="tab-content">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <div>
                        <h4 class="text-md font-medium text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                            <i class="fas fa-image mr-2 text-blue-400"></i>
                            Logo Aplikasi
                        </h4>

                        <div class="space-y-4">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Logo Saat Ini
                                </label>
                                <div class="flex items-center space-x-4">
                                    <div class="relative group">
                                        @if($currentLogo)
                                            <img src="{{ asset('storage/' . $currentLogo) }}" 
                                                 alt="Logo Sekolah" 
                                                 class="w-16 h-16 rounded-lg object-cover"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="w-16 h-16 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg flex items-center justify-center" style="display:none;">
                                                <i class="fas fa-image text-gray-400 text-xl"></i>
                                            </div>
                                            <button type="button" 
                                                    onclick="document.getElementById('school_logo').click()"
                                                    class="absolute inset-0 w-16 h-16 rounded-lg bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200 cursor-pointer">
                                                <i class="fas fa-camera text-white text-lg"></i>
                                            </button>
                                        @else
                                            <div class="w-16 h-16 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg flex items-center justify-center cursor-pointer"
                                                 onclick="document.getElementById('school_logo').click()">
                                                <i class="fas fa-camera text-gray-400 text-xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="text-sm text-gray-600 dark:text-gray-400">
                                        <p>Klik logo untuk mengganti foto</p>
                                        <p>Format: JPG, PNG, GIF | Maksimal: 2MB</p>
                                    </div>
                                </div>
                            </div>

                            <input type="file" 
                                   id="school_logo" 
                                   name="school_logo" 
                                   accept="image/*"
                                   class="hidden"
                                   onchange="document.getElementById('logoForm').submit()">
                        </div>
                    </div>

                    <div>
                        <h4 class="text-md font-medium text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-green-400"></i>
                            Informasi Aplikasi
                        </h4>

                        <div class="space-y-4">

                            <div>
                                <label for="app_short_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Nama Singkatan Aplikasi <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       id="app_short_name" 
                                       name="app_short_name" 
                                       value="{{ $appShortName }}"
                                       required
                                       maxlength="20"
                                       placeholder="Contoh: Aplikasi Absensi"
                                       class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                                              focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                              dark:bg-gray-700 dark:text-white">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Maksimal 20 karakter. Akan tampil di sidebar.
                                </p>
                                @error('app_short_name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="school_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Deskripsi Aplikasi
                                </label>
                                <input type="text" 
                                       id="school_description" 
                                       name="school_description" 
                                       value="{{ $schoolDescription }}"
                                       maxlength="20"
                                       placeholder="Contoh: Sistem Informasi"
                                       class="block w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg 
                                              focus:ring-2 focus:ring-blue-500 focus:border-transparent 
                                              dark:bg-gray-700 dark:text-white">
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Maksimal 20 karakter. Akan tampil di sidebar.
                                </p>
                                @error('school_description')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-6 bg-gray-50 dark:bg-gray-700 rounded-xl">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 flex items-center">
                        <i class="fas fa-eye mr-2 text-purple-500"></i>
                        Preview Tampilan
                    </h3>

                    <div class="bg-white dark:bg-gray-800 rounded-lg p-4 max-w-sm">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 flex items-center justify-center">
                                @if($currentLogo)
                                    <img src="{{ asset('storage/' . $currentLogo) }}" 
                                         alt="Logo Sekolah" 
                                         class="w-10 h-10 rounded-lg object-cover"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <i class="fas fa-school text-gray-400 text-xl" style="display:none;"></i>
                                @else
                                    <i class="fas fa-school text-gray-400 text-xl"></i>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">
                                    {{ $appShortName }}
                                </h2>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $schoolDescription }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Pengaturan
                    </button>
                </div>
            </div>

            <div id="content-appearance" class="tab-content hidden">
                <form method="POST" action="{{ route('settings.update') }}" class="space-y-8">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="form_type" value="appearance">

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-moon text-indigo-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white" data-translate="mode_tema">Mode Tema</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-translate="pilih_tema">Pilih tema aplikasi</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="theme_dark_mode" value="0">
                                    <input type="checkbox" 
                                           id="themeToggle" 
                                           name="theme_dark_mode" 
                                           value="1" 
                                           {{ session('theme_dark_mode', '0') == '1' ? 'checked' : '' }} 
                                           class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                                <p>🌙 Mode Gelap (Dark Mode)</p>
                                <p>☀️ Mode Terang (Light Mode)</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-columns text-green-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white" data-translate="sidebar">Sidebar</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-translate="tampilan_sidebar">Tampilan sidebar navigasi</p>
                                    </div>
                                </div>
                                <select name="sidebar_style" 
                                        id="sidebarStyle"
                                        class="text-sm border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                                    <option value="default" {{ session('sidebar_style', 'default') == 'default' ? 'selected' : '' }} data-translate="default">Default</option>
                                    <option value="compact" {{ session('sidebar_style', 'default') == 'compact' ? 'selected' : '' }} data-translate="compact">Compact</option>
                                    <option value="expanded" {{ session('sidebar_style', 'default') == 'expanded' ? 'selected' : '' }} data-translate="expanded">Expanded</option>
                                </select>
                            </div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">
                                <p>Pilih tampilan sidebar yang sesuai kebutuhan</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-paint-brush text-purple-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white" data-translate="warna_primer">Warna Primer</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-translate="warna_utama">Warna utama aplikasi</p>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    <input type="radio" name="primary_color" value="blue" {{ session('primary_color', 'blue') == 'blue' ? 'checked' : '' }} class="sr-only peer" id="color-blue">
                                    <button type="button" 
                                            onclick="selectColor('blue')" 
                                            class="w-8 h-8 rounded-full bg-blue-500 hover:bg-blue-600 border-2 {{ session('primary_color', 'blue') == 'blue' ? 'border-white ring-2 ring-blue-300' : 'border-white' }} transition-all duration-200"></button>

                                    <input type="radio" name="primary_color" value="green" {{ session('primary_color', 'blue') == 'green' ? 'checked' : '' }} class="sr-only peer" id="color-green">
                                    <button type="button" 
                                            onclick="selectColor('green')" 
                                            class="w-8 h-8 rounded-full bg-green-500 hover:bg-green-600 border-2 {{ session('primary_color', 'blue') == 'green' ? 'border-white ring-2 ring-green-300' : 'border-white' }} transition-all duration-200"></button>

                                    <input type="radio" name="primary_color" value="purple" {{ session('primary_color', 'blue') == 'purple' ? 'checked' : '' }} class="sr-only peer" id="color-purple">
                                    <button type="button" 
                                            onclick="selectColor('purple')" 
                                            class="w-8 h-8 rounded-full bg-purple-500 hover:bg-purple-600 border-2 {{ session('primary_color', 'blue') == 'purple' ? 'border-white ring-2 ring-purple-300' : 'border-white' }} transition-all duration-200"></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-text-height text-orange-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white" data-translate="ukuran_font">Ukuran Font</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-translate="atur_ukuran_teks">Atur ukuran teks aplikasi</p>
                                    </div>
                                </div>
                                <select name="font_size" 
                                        id="fontSize"
                                        class="text-sm border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                                    <option value="small" {{ session('font_size', 'medium') == 'small' ? 'selected' : '' }} data-translate="kecil">Kecil</option>
                                    <option value="medium" {{ session('font_size', 'medium') == 'medium' ? 'selected' : '' }} data-translate="sedang">Sedang</option>
                                    <option value="large" {{ session('font_size', 'medium') == 'large' ? 'selected' : '' }} data-translate="besar">Besar</option>
                                </select>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-language text-teal-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white" data-translate="bahasa">Bahasa</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400" data-translate="pilih_bahasa">Pilih bahasa aplikasi</p>
                                    </div>
                                </div>
                                <select name="language" 
                                        id="language"
                                        class="text-sm border-gray-300 dark:border-gray-600 rounded-lg px-3 py-2 bg-white dark:bg-gray-800 text-gray-800 dark:text-white">
                                    <option value="id" {{ session('language', 'id') == 'id' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                    <option value="en" {{ session('language', 'id') == 'en' ? 'selected' : '' }}>English</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <button type="submit" 
                                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Pengaturan Tampilan
                        </button>
                    </div>
                </form>
            </div>
        </form>

            <div id="content-roles" class="tab-content hidden">
                <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="form_type" value="permissions">

                <div class="mt-6 space-y-4">
                    <h3 class="text-lg font-medium text-gray-800 dark:text-white mb-4">Pengaturan Akses Fitur (Role Guru)</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-tachometer-alt text-blue-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Dashboard</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Akses halaman utama</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_dashboard]" value="0">
                                    <input type="checkbox" name="permissions[permission_dashboard]" value="1" {{ $permissions['permission_dashboard'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-chalkboard-teacher text-purple-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Data Guru</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola data guru</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_data_guru]" value="0">
                                    <input type="checkbox" name="permissions[permission_data_guru]" value="1" {{ $permissions['permission_data_guru'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-user-graduate text-green-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Data Siswa</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola data siswa</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_data_siswa]" value="0">
                                    <input type="checkbox" name="permissions[permission_data_siswa]" value="1" {{ $permissions['permission_data_siswa'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-school text-orange-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Data Kelas</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola data kelas</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_data_kelas]" value="0">
                                    <input type="checkbox" name="permissions[permission_data_kelas]" value="1" {{ $permissions['permission_data_kelas'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-book text-indigo-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Mata Pelajaran</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola mata pelajaran</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_mapel]" value="0">
                                    <input type="checkbox" name="permissions[permission_mapel]" value="1" {{ $permissions['permission_mapel'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-users text-red-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Manajemen Akun</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola akun pengguna</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_manajemen_akun]" value="0">
                                    <input type="checkbox" name="permissions[permission_manajemen_akun]" value="1" {{ $permissions['permission_manajemen_akun'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-history text-yellow-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">History</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Lihat history aktivitas</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_histori]" value="0">
                                    <input type="checkbox" name="permissions[permission_histori]" value="1" {{ $permissions['permission_histori'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-cyan-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Jadwal Pelajaran</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola jadwal pelajaran</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_jadwal_pelajaran]" value="0">
                                    <input type="checkbox" name="permissions[permission_jadwal_pelajaran]" value="1" {{ $permissions['permission_jadwal_pelajaran'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-book-open text-orange-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Kegiatan Mengajar</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Input kegiatan harian</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_kegiatan]" value="0">
                                    <input type="checkbox" name="permissions[permission_kegiatan]" value="1" {{ $permissions['permission_kegiatan'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-user-check text-green-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Absensi</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Input dan lihat absensi</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_absensi]" value="0">
                                    <input type="checkbox" name="permissions[permission_absensi]" value="1" {{ $permissions['permission_absensi'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-file-alt text-purple-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Laporan</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Generate dan lihat laporan</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_laporan]" value="0">
                                    <input type="checkbox" name="permissions[permission_laporan]" value="1" {{ $permissions['permission_laporan'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-calendar-alt text-red-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Jadwal</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Lihat dan kelola jadwal</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_jadwal]" value="0">
                                    <input type="checkbox" name="permissions[permission_jadwal]" value="1" {{ $permissions['permission_jadwal'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-globe text-blue-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Fitur Web</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Akses fitur web</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_fitur_web]" value="0">
                                    <input type="checkbox" name="permissions[permission_fitur_web]" value="1" {{ $permissions['permission_fitur_web'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-cog text-gray-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Pengaturan</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Akses pengaturan sistem</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_pengaturan]" value="0">
                                    <input type="checkbox" name="permissions[permission_pengaturan]" value="1" {{ $permissions['permission_pengaturan'] == '1' ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center">
                                    <i class="fas fa-user-circle text-indigo-500 mr-3"></i>
                                    <div>
                                        <h4 class="font-medium text-gray-800 dark:text-white">Profil</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">Kelola profil pribadi</p>
                                    </div>
                                </div>
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="hidden" name="permissions[permission_profile]" value="0">
                                    <input type="checkbox" name="permissions[permission_profile]" value="1" {{ $permissions['permission_profile'] == '1' ? 'checked' : '' }} class="sr-only peer" checked disabled>
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-600 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                                </label>
                            </div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                * Profil selalu aktif untuk semua role
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                    <p class="text-sm text-yellow-800 dark:text-yellow-200">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Informasi:</strong> Siswa tidak memiliki akses ke aplikasi ini. Sistem ini dirancang khusus untuk admin dan guru.
                    </p>
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" 
                            class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Pengaturan
                    </button>
                </div>
                </form>
            </div>

            <script>
                function showTab(tabName) {
                    // Hide all tab contents
                    const contents = document.querySelectorAll('.tab-content');
                    contents.forEach(content => {
                        content.classList.add('hidden');
                    });

                    // Remove active class from all tabs
                    const tabs = document.querySelectorAll('.tab-button');
                    tabs.forEach(tab => {
                        tab.classList.remove('active', 'bg-white', 'dark:bg-gray-600', 'shadow-sm');
                        tab.classList.add('bg-transparent', 'dark:bg-transparent');
                    });

                    // Show selected tab content
                    const selectedContent = document.getElementById('content-' + tabName);
                    if (selectedContent) {
                        selectedContent.classList.remove('hidden');
                    }

                    // Add active class to selected tab
                    const activeTab = document.getElementById('tab-' + tabName);
                    if (activeTab) {
                        activeTab.classList.add('active', 'bg-white', 'dark:bg-gray-600', 'shadow-sm');
                        activeTab.classList.remove('bg-transparent', 'dark:bg-transparent');
                    }
                }

                // Theme Toggle Function
                function toggleTheme() {
                    const html = document.documentElement;
                    const themeToggle = document.getElementById('themeToggle');
                    const isDark = themeToggle.checked;

                    if (isDark) {
                        html.classList.add('dark');
                        localStorage.setItem('theme', 'dark');
                    } else {
                        html.classList.remove('dark');
                        localStorage.setItem('theme', 'light');
                    }
                }

                // Color Selection Function
                function selectColor(color) {
                    console.log('Selecting color:', color);

                    // Update radio button
                    const radioInput = document.getElementById('color-' + color);
                    if (radioInput) {
                        radioInput.checked = true;
                    }

                    // Update button styles
                    const colorButtons = document.querySelectorAll('[onclick^="selectColor"]');
                    colorButtons.forEach(button => {
                        // Remove all ring styles
                        button.classList.remove('ring-2', 'ring-blue-300', 'ring-green-300', 'ring-purple-300', 
                                              'ring-offset-2', 'ring-offset-white', 'ring-offset-gray-800');
                    });

                    // Add ring to selected color
                    const selectedButton = document.querySelector('[onclick="selectColor(\'' + color + '\')"]');
                    if (selectedButton) {
                        selectedButton.classList.add('ring-2', 'ring-offset-2', 'ring-' + color + '-300');

                        // Add ring offset based on theme
                        if (document.documentElement.classList.contains('dark')) {
                            selectedButton.classList.add('ring-offset-gray-800');
                        } else {
                            selectedButton.classList.add('ring-offset-white');
                        }
                    }

                    // Apply color theme immediately
                    applyColorTheme(color);

                    // Save to localStorage
                    localStorage.setItem('primaryColor', color);

                    // Update form hidden input
                    const hiddenInput = document.querySelector('input[name="primary_color"][value="' + color + '"]');
                    if (hiddenInput) {
                        hiddenInput.checked = true;
                    }
                }

                // Apply Color Theme
                function applyColorTheme(color) {
                    console.log('Applying color theme:', color);
                    const root = document.documentElement;

                    // Remove existing color classes
                    document.body.classList.remove('theme-blue', 'theme-green', 'theme-purple');

                    // Add new theme class
                    document.body.classList.add('theme-' + color);

                    // Update CSS variables for dynamic theming
                    const colorMap = {
                        blue: {
                            primary: '59, 130, 246',   // blue-500
                            hover: '37, 99, 235',      // blue-600
                            light: '219, 234, 254',    // blue-100
                            dark: '29, 78, 216',       // blue-700
                            bg: '239, 246, 255'        // blue-50
                        },
                        green: {
                            primary: '34, 197, 94',    // green-500
                            hover: '22, 163, 74',     // green-600
                            light: '220, 252, 231',    // green-100
                            dark: '21, 128, 61',       // green-700
                            bg: '240, 253, 244'        // green-50
                        },
                        purple: {
                            primary: '168, 85, 247',   // purple-500
                            hover: '147, 51, 234',    // purple-600
                            light: '233, 213, 255',    // purple-100
                            dark: '126, 34, 206',      // purple-700
                            bg: '250, 245, 255'        // purple-50
                        }
                    };

                    if (colorMap[color]) {
                        root.style.setProperty('--color-primary-rgb', colorMap[color].primary);
                        root.style.setProperty('--color-hover-rgb', colorMap[color].hover);
                        root.style.setProperty('--color-light-rgb', colorMap[color].light);
                        root.style.setProperty('--color-dark-rgb', colorMap[color].dark);
                        root.style.setProperty('--color-bg-rgb', colorMap[color].bg);

                        // Apply to existing elements with primary colors
                        applyColorToElements(color, colorMap[color]);
                    }
                }

                // Apply colors to existing elements
                function applyColorToElements(color, colorMap) {
                    // Update buttons with primary colors
                    const primaryButtons = document.querySelectorAll('.bg-blue-600, .bg-green-600, .bg-purple-600');
                    primaryButtons.forEach(btn => {
                        // Remove existing color classes
                        btn.classList.remove('bg-blue-600', 'bg-green-600', 'bg-purple-600', 
                                          'hover:bg-blue-700', 'hover:bg-green-700', 'hover:bg-purple-700');
                        // Add new color classes
                        btn.classList.add('bg-' + color + '-600', 'hover:bg-' + color + '-700');
                    });

                    // Update focus rings and borders
                    const focusElements = document.querySelectorAll('[class*="focus:ring-blue"], [class*="focus:ring-green"], [class*="focus:ring-purple"]');
                    focusElements.forEach(el => {
                        el.classList.remove('focus:ring-blue-300', 'focus:ring-green-300', 'focus:ring-purple-300',
                                          'focus:ring-blue-800', 'focus:ring-green-800', 'focus:ring-purple-800');
                        el.classList.add('focus:ring-' + color + '-300', 'focus:ring-' + color + '-800');
                    });

                    // Update text colors
                    const textElements = document.querySelectorAll('.text-blue-600, .text-green-600, .text-purple-600');
                    textElements.forEach(el => {
                        el.classList.remove('text-blue-600', 'text-green-600', 'text-purple-600',
                                          'hover:text-blue-800', 'hover:text-green-800', 'hover:text-purple-800',
                                          'dark:text-blue-400', 'dark:text-green-400', 'dark:text-purple-400',
                                          'dark:hover:text-blue-300', 'dark:hover:text-green-300', 'dark:hover:text-purple-300');
                        el.classList.add('text-' + color + '-600', 'hover:text-' + color + '-800',
                                       'dark:text-' + color + '-400', 'dark:hover:text-' + color + '-300');
                    });
                }

                // Font Size Function
                function applyFontSize(size) {
                    console.log('Applying font size:', size);
                    const root = document.documentElement;

                    const sizeMap = {
                        small: {
                            base: '14px',
                            scale: '0.875'
                        },
                        medium: {
                            base: '16px',
                            scale: '1'
                        },
                        large: {
                            base: '18px',
                            scale: '1.125'
                        }
                    };

                    if (sizeMap[size]) {
                        // Set base font size
                        root.style.fontSize = sizeMap[size].base;
                        root.style.setProperty('--font-scale', sizeMap[size].scale);

                        // Apply font size scaling to common elements
                        applyFontSizeToElements(sizeMap[size].scale);
                    }
                }

                // Apply font size to elements
                function applyFontSizeToElements(scale) {
                    const scaleValue = parseFloat(scale);

                    // Elements that should scale with font size
                    const scalableElements = document.querySelectorAll('body, .text-sm, .text-base, .text-lg, .text-xl, .text-2xl, h1, h2, h3, h4, h5, h6, p, span, div');

                    scalableElements.forEach(el => {
                        // Get current font size
                        const currentSize = window.getComputedStyle(el).fontSize;
                        const currentSizeValue = parseFloat(currentSize);

                        // Apply scaling
                        if (currentSizeValue > 0) {
                            const newSize = currentSizeValue * scaleValue;
                            el.style.fontSize = newSize + 'px';
                        }
                    });

                    // Update Tailwind classes dynamically
                    updateTailwindFontClasses(scaleValue);
                }

                // Update Tailwind font classes
                function updateTailwindFontClasses(scale) {
                    const style = document.createElement('style');
                    style.textContent = `
                        .dynamic-font-scale {
                            font-size: calc(1rem * ${scale}) !important;
                        }
                        .dynamic-font-scale-sm {
                            font-size: calc(0.875rem * ${scale}) !important;
                        }
                        .dynamic-font-scale-lg {
                            font-size: calc(1.125rem * ${scale}) !important;
                        }
                        .dynamic-font-scale-xl {
                            font-size: calc(1.25rem * ${scale}) !important;
                        }
                        .dynamic-font-scale-2xl {
                            font-size: calc(1.5rem * ${scale}) !important;
                        }
                    `;

                    // Remove existing dynamic font styles
                    const existingStyle = document.getElementById('dynamic-font-styles');
                    if (existingStyle) {
                        existingStyle.remove();
                    }

                    style.id = 'dynamic-font-styles';
                    document.head.appendChild(style);

                    // Add dynamic font class to body
                    document.body.classList.add('dynamic-font-scale');
                }

                // Language Function
                function applyLanguage(lang) {
                    console.log('Applying language:', lang);

                    // Language translations
                    const translations = {
                        id: {
                            // Navigation
                            'dashboard': 'Dashboard',
                            'kegiatan': 'Kegiatan',
                            'jadwal': 'Jadwal',
                            'laporan': 'Laporan',
                            'pengaturan': 'Pengaturan',
                            'profil': 'Profil',
                            'keluar': 'Keluar',

                            // Settings page
                            'pengaturan_umum': 'Pengaturan Umum',
                            'tampilan_aplikasi': 'Tampilan Aplikasi',
                            'akses_roles': 'Akses Roles',
                            'nama_aplikasi': 'Nama Aplikasi',
                            'nama_sekolah': 'Nama Sekolah',
                            'deskripsi': 'Deskripsi',
                            'logo_sekolah': 'Logo Sekolah',
                            'mode_tema': 'Mode Tema',
                            'sidebar': 'Sidebar',
                            'warna_primer': 'Warna Primer',
                            'ukuran_font': 'Ukuran Font',
                            'bahasa': 'Bahasa',
                            'simpan_pengaturan': 'Simpan Pengaturan',

                            // Font sizes
                            'kecil': 'Kecil',
                            'sedang': 'Sedang',
                            'besar': 'Besar',

                            // Sidebar styles
                            'default': 'Default',
                            'compact': 'Compact',
                            'expanded': 'Expanded',

                            // Descriptions
                            'atur_nama_aplikasi': 'Atur nama aplikasi yang akan ditampilkan',
                            'atur_nama_sekolah': 'Masukkan nama institusi sekolah',
                            'atur_deskripsi': 'Deskripsikan aplikasi secara singkat',
                            'upload_logo': 'Upload logo sekolah',
                            'pilih_tema': 'Pilih tema aplikasi',
                            'tampilan_sidebar': 'Tampilan sidebar navigasi',
                            'warna_utama': 'Warna utama aplikasi',
                            'atur_ukuran_teks': 'Atur ukuran teks aplikasi',
                            'pilih_bahasa': 'Pilih bahasa aplikasi'
                        },
                        en: {
                            // Navigation
                            'dashboard': 'Dashboard',
                            'kegiatan': 'Activities',
                            'jadwal': 'Schedule',
                            'laporan': 'Reports',
                            'pengaturan': 'Settings',
                            'profil': 'Profile',
                            'keluar': 'Logout',

                            // Settings page
                            'pengaturan_umum': 'General Settings',
                            'tampilan_aplikasi': 'Appearance',
                            'akses_roles': 'Access Roles',
                            'nama_aplikasi': 'Application Name',
                            'nama_sekolah': 'School Name',
                            'deskripsi': 'Description',
                            'logo_sekolah': 'School Logo',
                            'mode_tema': 'Theme Mode',
                            'sidebar': 'Sidebar',
                            'warna_primer': 'Primary Color',
                            'ukuran_font': 'Font Size',
                            'bahasa': 'Language',
                            'simpan_pengaturan': 'Save Settings',

                            // Font sizes
                            'kecil': 'Small',
                            'sedang': 'Medium',
                            'besar': 'Large',

                            // Sidebar styles
                            'default': 'Default',
                            'compact': 'Compact',
                            'expanded': 'Expanded',

                            // Descriptions
                            'atur_nama_aplikasi': 'Set application display name',
                            'atur_nama_sekolah': 'Enter school institution name',
                            'atur_deskripsi': 'Briefly describe the application',
                            'upload_logo': 'Upload school logo',
                            'pilih_tema': 'Choose application theme',
                            'tampilan_sidebar': 'Sidebar navigation display',
                            'warna_utama': 'Primary application color',
                            'atur_ukuran_teks': 'Adjust application text size',
                            'pilih_bahasa': 'Choose application language'
                        }
                    };

                    // Apply translations to elements with data-translate attribute
                    const translatableElements = document.querySelectorAll('[data-translate]');
                    translatableElements.forEach(element => {
                        const key = element.getAttribute('data-translate');
                        if (translations[lang] && translations[lang][key]) {
                            // Handle different element types
                            if (element.tagName === 'INPUT' || element.tagName === 'TEXTAREA') {
                                element.placeholder = translations[lang][key];
                            } else {
                                element.textContent = translations[lang][key];
                            }
                        }
                    });

                    // Update HTML lang attribute
                    document.documentElement.setAttribute('lang', lang);

                    // Update direction (RTL/LTR) if needed
                    if (lang === 'ar' || lang === 'he') {
                        document.documentElement.setAttribute('dir', 'rtl');
                    } else {
                        document.documentElement.setAttribute('dir', 'ltr');
                    }

                    // Update language select
                    const languageSelect = document.getElementById('language');
                    if (languageSelect) {
                        languageSelect.value = lang;
                    }

                    // Save to localStorage
                    localStorage.setItem('language', lang);

                    // Add language class to body for CSS targeting
                    document.body.classList.remove('lang-id', 'lang-en');
                    document.body.classList.add('lang-' + lang);
                }

                // Initialize language on page load
                function initializeLanguage() {
                    const savedLanguage = localStorage.getItem('language') || '{{ session("language", "id") }}';
                    applyLanguage(savedLanguage);
                }

                // Sidebar Style Function
                function applySidebarStyle(style) {
                    const sidebar = document.querySelector('aside') || document.querySelector('.sidebar') || document.querySelector('[class*="sidebar"]');
                    if (!sidebar) {
                        console.log('Sidebar element not found');
                        return;
                    }

                    console.log('Applying sidebar style:', style);

                    // Remove existing sidebar classes
                    sidebar.classList.remove('sidebar-compact', 'sidebar-expanded', 'w-64', 'w-56', 'w-80');

                    // Apply new style based on selection
                    switch(style) {
                        case 'compact':
                            sidebar.classList.add('sidebar-compact', 'w-56');
                            // Update all sidebar items to be more compact
                            const sidebarItems = sidebar.querySelectorAll('li, .nav-item');
                            sidebarItems.forEach(item => {
                                item.classList.add('py-1', 'text-sm');
                            });
                            break;
                        case 'expanded':
                            sidebar.classList.add('sidebar-expanded', 'w-80');
                            // Update all sidebar items to be more spacious
                            const expandedItems = sidebar.querySelectorAll('li, .nav-item');
                            expandedItems.forEach(item => {
                                item.classList.add('py-3', 'text-base');
                            });
                            break;
                        default:
                            sidebar.classList.add('w-64');
                            // Reset to default spacing
                            const defaultItems = sidebar.querySelectorAll('li, .nav-item');
                            defaultItems.forEach(item => {
                                item.classList.remove('py-1', 'py-3', 'text-sm', 'text-base');
                                item.classList.add('py-2');
                            });
                    }
                }

                // Initialize theme on page load
                document.addEventListener('DOMContentLoaded', function() {
                    // Auto-show tab based on URL parameter
                    const urlParams = new URLSearchParams(window.location.search);
                    const tab = urlParams.get('tab');
                    if (tab && ['main', 'appearance', 'roles'].includes(tab)) {
                        showTab(tab);
                    }

                    // Initialize theme - check both localStorage and session data
                    const savedTheme = localStorage.getItem('theme') || '{{ session("theme_dark_mode", "0") == "1" ? "dark" : "light" }}';
                    const themeToggle = document.getElementById('themeToggle');
                    const html = document.documentElement;

                    if (savedTheme === 'dark') {
                        html.classList.add('dark');
                        if (themeToggle) themeToggle.checked = true;
                    } else {
                        html.classList.remove('dark');
                        if (themeToggle) themeToggle.checked = false;
                    }

                    // Add event listener for theme toggle
                    if (themeToggle) {
                        themeToggle.addEventListener('change', toggleTheme);
                    }

                    // Initialize color theme - check both localStorage and session data
                    const savedColor = localStorage.getItem('primaryColor') || '{{ session("primary_color", "blue") }}';
                    applyColorTheme(savedColor);

                    // Update color buttons to reflect current selection
                    const colorButtons = document.querySelectorAll('[onclick^="selectColor"]');
                    colorButtons.forEach(button => {
                        button.classList.remove('ring-2', 'ring-blue-300', 'ring-green-300', 'ring-purple-300');
                    });
                    const selectedButton = document.querySelector('[onclick="selectColor(\'' + savedColor + '\')"]');
                    if (selectedButton) {
                        selectedButton.classList.add('ring-2', 'ring-' + savedColor + '-300');
                    }

                    // Initialize font size - check both localStorage and session data
                    const savedFontSize = localStorage.getItem('fontSize') || '{{ session("font_size", "medium") }}';
                    applyFontSize(savedFontSize);

                    // Update font size select to reflect current selection
                    const fontSizeSelect = document.getElementById('fontSize');
                    if (fontSizeSelect) {
                        fontSizeSelect.value = savedFontSize;
                    }

                    // Initialize sidebar style - check both localStorage and session data
                    const savedSidebarStyle = localStorage.getItem('sidebarStyle') || '{{ session("sidebar_style", "default") }}';
                    applySidebarStyle(savedSidebarStyle);

                    // Update sidebar style select to reflect current selection
                    const sidebarStyleSelect = document.getElementById('sidebarStyle');
                    if (sidebarStyleSelect) {
                        sidebarStyleSelect.value = savedSidebarStyle;
                    }

                    // Initialize language - check both localStorage and session data
                    const savedLanguage = localStorage.getItem('language') || '{{ session("language", "id") }}';
                    initializeLanguage();

                    // Update language select to reflect current selection
                    const languageSelect = document.getElementById('language');
                    if (languageSelect) {
                        languageSelect.value = savedLanguage;
                    }

                    // Add event listeners for other controls
                    const fontSizeSelectElement = document.getElementById('fontSize');
                    if (fontSizeSelectElement) {
                        fontSizeSelectElement.addEventListener('change', function() {
                            applyFontSize(this.value);
                            localStorage.setItem('fontSize', this.value);
                        });
                    }

                    const sidebarStyleSelectElement = document.getElementById('sidebarStyle');
                    if (sidebarStyleSelectElement) {
                        sidebarStyleSelectElement.addEventListener('change', function() {
                            applySidebarStyle(this.value);
                            localStorage.setItem('sidebarStyle', this.value);
                        });
                    }

                    const languageSelectElement = document.getElementById('language');
                    if (languageSelectElement) {
                        languageSelectElement.addEventListener('change', function() {
                            applyLanguage(this.value);
                            localStorage.setItem('language', this.value);
                        });
                    }
                });

                // Save settings to localStorage when form is submitted
                document.addEventListener('DOMContentLoaded', function() {
                    const appearanceForm = document.querySelector('#content-appearance form');
                    if (appearanceForm) {
                        appearanceForm.addEventListener('submit', function(e) {
                            console.log('Appearance form submitted');

                            // Get current values from form
                            const themeToggle = document.getElementById('themeToggle');
                            const selectedColor = document.querySelector('input[name="primary_color"]:checked');
                            const fontSize = document.getElementById('fontSize');
                            const sidebarStyle = document.getElementById('sidebarStyle');
                            const language = document.getElementById('language');

                            // Save all settings to localStorage
                            if (themeToggle) {
                                const themeValue = themeToggle.checked ? 'dark' : 'light';
                                localStorage.setItem('theme', themeValue);
                                console.log('Theme saved:', themeValue);
                            }

                            if (selectedColor) {
                                localStorage.setItem('primaryColor', selectedColor.value);
                                console.log('Color saved:', selectedColor.value);
                            }

                            if (fontSize) {
                                localStorage.setItem('fontSize', fontSize.value);
                                console.log('Font size saved:', fontSize.value);
                            }

                            if (sidebarStyle) {
                                localStorage.setItem('sidebarStyle', sidebarStyle.value);
                                console.log('Sidebar style saved:', sidebarStyle.value);
                            }

                            if (language) {
                                localStorage.setItem('language', language.value);
                                console.log('Language saved:', language.value);
                            }

                            // Apply settings immediately
                            if (selectedColor) {
                                applyColorTheme(selectedColor.value);
                            }
                            if (fontSize) {
                                applyFontSize(fontSize.value);
                            }
                            if (sidebarStyle) {
                                applySidebarStyle(sidebarStyle.value);
                            }
                        });
                    }
                });

                // Add debug function to check current settings
                function debugSettings() {
                    console.log('Current Settings:');
                    console.log('Theme:', localStorage.getItem('theme'));
                    console.log('Color:', localStorage.getItem('primaryColor'));
                    console.log('Font Size:', localStorage.getItem('fontSize'));
                    console.log('Sidebar Style:', localStorage.getItem('sidebarStyle'));
                    console.log('Language:', localStorage.getItem('language'));
                }
            </script>
        </div>
    </div>
@endsection
