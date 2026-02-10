<!DOCTYPE html>
<html lang="id" class="{{ session('dark_mode') ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Sekolah')</title>

    @php
        $logoPath = \App\Models\Setting::get('school_logo');
        if ($logoPath) {
            $faviconUrl = asset('storage/' . $logoPath) . '?v=' . time();
        } else {
            $faviconUrl = asset('favicon-default.png') . '?v=' . time();
        }
    @endphp
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $faviconUrl }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $faviconUrl }}">
    <link rel="apple-touch-icon" href="{{ $faviconUrl }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/vitepress-switch.css') }}">

    <style>
        /* Only body background black in dark mode */
        body.dark {
            background-color: black !important;
        }

        html.dark body {
            background-color: black !important;
        }

        /* Mobile menu sidebar to red */
        .dark .absolute.inset-y-0.left-0.w-64.bg-white {
            background-color: #111111  !important;
        }

        /* Simple working layout */
        .dark .bg-gray-800 {
            background-color: #111111  !important;
        }

        /* Main container fix */
        .flex.h-screen {
            overflow: hidden !important;
        }

        .flex-1.overflow-auto {
            overflow: auto !important;
            height: 100vh !important;
        }

        /* Desktop sidebar flex layout */
        .w-64.flex.flex-col {
            display: flex !important;
            flex-direction: column !important;
            height: 100vh !important;
            overflow: hidden !important;
        }

        .sidebar-nav {
            margin-bottom: 7rem !important;
            flex: 1 !important;
            overflow-y: auto !important;
            padding-right: 8px !important;
        }

        .sidebar-profile {
            margin-top: auto !important;
            padding: 1rem !important;
            flex-shrink: 0 !important;
        }

        /* Dropdown positioning - muncul ke atas */
        .absolute.bottom-full {
            bottom: 100% !important;
            top: auto !important;
            transform: translateY(0) !important;
            z-index: 9999 !important;
        }

        /* Pastikan dropdown tidak terpotong */
        .sidebar-profile {
            position: relative !important;
            overflow: visible !important;
        }

        .mobile-profile {
            position: relative !important;
            overflow: visible !important;
        }

        /* Mobile sidebar flex layout */
        .mobile-nav {
            margin-bottom: 7rem !important;
            flex: 1 !important;
            overflow-y: auto !important;
        }

        /* Sidebar transition */
        .sidebar {
            transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
            opacity: 0;
            position: absolute;
            z-index: -1;
        }

        .sidebar-toggle-btn {
            transition: transform 0.3s ease-in-out;
        }

        .sidebar-toggle-btn.rotated {
            transform: rotate(180deg);
        }

        /* Main content takes remaining space automatically */
        .main-content {
            transition: all 0.3s ease-in-out;
            flex: 1;
        }

        /* Mobile responsive - no margin on mobile */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0 !important;
            }
        }

        /* Hide scrollbar when sidebar is collapsed */
        .sidebar.collapsed {
            overflow: hidden;
        }

        /* Remove outline from sidebar */
        .sidebar,
        .sidebar * {
            outline: none !important;
            border: none !important;
            box-shadow: none !important;
        }

        /* Remove focus ring from sidebar links */
        .sidebar a:focus {
            outline: none !important;
            box-shadow: none !important;
            border: none !important;
        }

        /* Remove any border from sidebar except profile separator */
        .sidebar {
            border: none !important;
            border-right: none !important;
            box-shadow: none !important;
        }

        /* Allow profile separator border */
        .sidebar-profile {
            border-top: 2px solid !important;
            border-color: rgb(229 231 235) !important; /* gray-200 */
        }

        .dark .sidebar-profile {
            border-color: rgb(55 65 81) !important; /* gray-700 */
        }

        /* Remove border from main content */
        .main-content {
            border: none !important;
            border-left: none !important;
            box-shadow: none !important;
        }

        /* Hide scrollbars more specifically */
        ::-webkit-scrollbar {
            width: 0px !important;
            height: 0px !important;
            background: transparent !important;
        }

        /* Hide scrollbar for specific scrollable elements */
        .overflow-y-auto::-webkit-scrollbar,
        .overflow-x-auto::-webkit-scrollbar,
        .sidebar-nav::-webkit-scrollbar,
        .mobile-nav::-webkit-scrollbar,
        .main-content::-webkit-scrollbar,
        table::-webkit-scrollbar {
            width: 0px !important;
            height: 0px !important;
            display: none !important;
        }

        .overflow-y-auto,
        .overflow-x-auto,
        .sidebar-nav,
        .mobile-nav,
        .main-content {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }

        /* Deepseek Icon Button Styles */
        .ds-icon-button {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border: none;
            background: transparent;
            cursor: pointer;
            color: rgb(107 114 128); /* gray-500 */
            transition: color 0.2s ease;
        }

        .ds-icon-button:hover {
            color: rgb(55 65 81); /* gray-700 */
        }

        .dark .ds-icon-button {
            color: rgb(156 163 175); /* gray-400 */
        }

        .dark .ds-icon-button:hover {
            color: rgb(209 213 219); /* gray-300 */
        }

        .ds-icon-button__hover-bg {
            position: absolute;
            inset: 0;
            background: rgb(229 231 235); /* gray-200 */
            border-radius: 6px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .ds-icon-button:hover .ds-icon-button__hover-bg {
            opacity: 1;
        }

        .dark .ds-icon-button__hover-bg {
            background: rgb(55 65 81); /* gray-700 */
        }

        .ds-icon {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ds-focus-ring {
            position: absolute;
            inset: -2px;
            border: 2px solid transparent;
            border-radius: 8px;
            transition: border-color 0.2s ease;
            display: none; /* Hide focus ring */
        }

        .ds-icon-button:focus .ds-focus-ring {
            display: none; /* Hide focus ring on focus */
        }

        .ds-icon-button--l {
            width: 40px;
            height: 40px;
        }

        .ds-icon-button--sizing-icon .ds-icon {
            width: 16px;
            height: 16px;
        }

        /* History dropdown chevron rotation */
        .chevron-rotate {
            transform: rotate(180deg);
            transition: transform 0.2s ease-in-out;
        }

        /* Dropdown transitions */
        .dropdown-transition {
            transition: all 0.2s ease-in-out;
        }

        .mobile-profile {
            margin-top: auto !important;
            padding: 1rem !important;
            flex-shrink: 0 !important;
        }

        /* All element backgrounds to darker black */
        .dark .bg-white {
            background-color: #0d0d0d !important;
        }

        .dark .bg-gray-50 {
            background-color: #0a0a0a !important;
        }

        .dark .bg-gray-100 {
            background-color: #0d0d0d !important;
        }

        .dark .bg-gray-800 {
            background-color: #0d0d0d !important;
        }

        .dark .bg-gray-900 {
            background-color: #0d0d0d !important;
        }

        /* Table backgrounds */
        .dark table {
            background-color: #0d0d0d !important;
        }

        .dark tbody {
            background-color: #0d0d0d !important;
        }

        .dark thead {
            background-color: #0d0d0d !important;
        }

        /* Laporan page specific styles */
        .dark .laporan-card {
            background-color: #0d0d0d !important;
        }

        .dark .statistik-box {
            background-color: #0d0d0d !important;
        }

        .dark .statistik-item {
            background-color: #0d0d0d !important;
        }

        .dark .quick-export-container {
            background-color: #0d0d0d !important;
        }

        .dark .stat-title {
            color: #e5e7eb !important;
        }
    </style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @stack('styles')
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200 min-h-screen transition-colors duration-300 {{ request()->routeIs('laporan.*') ? 'laporan-page' : '' }}">

    @auth
        @php
            $permissions = [
                'permission_dashboard' => \App\Models\Setting::get('permission_dashboard'),
                'permission_data_guru' => \App\Models\Setting::get('permission_data_guru'),
                'permission_data_siswa' => \App\Models\Setting::get('permission_data_siswa'),
                'permission_data_kelas' => \App\Models\Setting::get('permission_data_kelas'),
                'permission_mapel' => \App\Models\Setting::get('permission_mapel'),
                'permission_manajemen_akun' => \App\Models\Setting::get('permission_manajemen_akun'),
                'permission_histori' => \App\Models\Setting::get('permission_histori'),
                'permission_jadwal_pelajaran' => \App\Models\Setting::get('permission_jadwal_pelajaran'),
                'permission_fitur_web' => \App\Models\Setting::get('permission_fitur_web'),
                'permission_pengaturan' => \App\Models\Setting::get('permission_pengaturan'),
                'permission_absensi' => \App\Models\Setting::get('permission_absensi'),
                'permission_kegiatan' => \App\Models\Setting::get('permission_kegiatan'),
                'permission_laporan' => \App\Models\Setting::get('permission_laporan'),
                'permission_jadwal' => \App\Models\Setting::get('permission_jadwal'),
                'permission_profile' => \App\Models\Setting::get('permission_profile'),
            ];
        @endphp

        <div class="flex h-screen">

            <div id="sidebar" class="sidebar w-64 bg-white dark:bg-gray-800 hidden md:block flex flex-col h-full">

                <div class="p-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 flex items-center justify-center">
                            @if(\App\Models\Setting::get('school_logo'))
                                <img src="{{ asset('storage/' . \App\Models\Setting::get('school_logo')) }}" 
                                     alt="Logo Sekolah" 
                                     class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <i class="fas fa-school text-white text-xl"></i>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="font-bold text-gray-800 dark:text-white leading-tight truncate" 
                                style="font-size: clamp(0.875rem, 2vw, 1.1rem); line-height: 1.2;">
                                {{ \App\Models\Setting::get('app_short_name', 'Admin Sekolah') }}
                            </h2>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate" style="max-width: 180px;">
                                {{ Str::limit(\App\Models\Setting::get('school_description', 'Sistem Informasi'), 20) }}
                            </p>
                        </div>
                    </div>
                </div>

                <nav class="sidebar-nav px-4 space-y-1 flex-1 overflow-y-auto">

                    @if(Auth::user()->role === 'admin' || (Auth::user()->role === 'guru' && $permissions['permission_dashboard'] == '1'))
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-tachometer-alt w-6 mr-3"></i>
                        <span>Dashboard</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_data_guru'] == '1')
                    <a href="{{ route('guru.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('guru.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-chalkboard-teacher w-6 mr-3"></i>
                        <span>Data Guru</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_data_siswa'] == '1')
                    <a href="{{ route('siswa.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('siswa.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-user-graduate w-6 mr-3"></i>
                        <span>Data Siswa</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_data_kelas'] == '1')
                    <a href="{{ route('kelas.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('kelas.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-school w-6 mr-3"></i>
                        <span>Data Kelas</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_mapel'] == '1')
                    <a href="{{ route('mapel.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('mapel.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-book w-6 mr-3"></i>
                        <span>Mata Pelajaran</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_manajemen_akun'] == '1')
                    <a href="{{ route('users.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('users.index') || request()->routeIs('users.create') || request()->routeIs('users.show') || request()->routeIs('users.edit') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-users w-6 mr-3"></i>
                        <span>Manajemen Akun</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_histori'] == '1')
                    <a href="{{ route('histori.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('histori.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-history w-6 mr-3"></i>
                        <span>Histori</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_jadwal_pelajaran'] == '1')
                    <a href="{{ route('jadwal.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-calendar-alt w-6 mr-3"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>
                    @endif

                    @if(Auth::user() && Auth::user()->role === 'guru')
                    @if($permissions['permission_jadwal'] == '1')
                    <a href="{{ route('jadwal.my-schedule') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('jadwal.my-schedule') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-calendar-check w-6 mr-3"></i>
                        <span>Jadwal Saya</span>
                    </a>
                    @endif
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_kegiatan'] == '1')
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.kegiatan.index') : route('kegiatan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('kegiatan.*') || request()->routeIs('admin.kegiatan.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-book-open w-6 mr-3"></i>
                        <span>Kegiatan Mengajar</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin' || $permissions['permission_absensi'] == '1')
                    <a href="{{ route('absensi.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('absensi.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-user-check w-6 mr-3"></i>
                        <span>Absensi</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('laporan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-file-alt w-6 mr-3"></i>
                        <span>Laporan</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'guru' && $permissions['permission_laporan'] == '1')
                    <a href="{{ route('laporan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-file-alt w-6 mr-3"></i>
                        <span>Laporan</span>
                    </a>
                    @endif
                    @if(Auth::user()->role === 'admin' || $permissions['permission_fitur_web'] == '1')
                    <a href="{{ route('fitur-aplikasi.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('fitur-aplikasi.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-star w-6 mr-3"></i>
                        <span>Fitur Aplikasi</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'admin')
                    <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('settings.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-cog w-6 mr-3"></i>
                        <span>Pengaturan</span>
                    </a>
                    @endif

                    @if(Auth::user()->role === 'guru' && $permissions['permission_pengaturan'] == '1')
                    <a href="{{ route('settings.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('settings.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-cog w-6 mr-3"></i>
                        <span>Pengaturan</span>
                    </a>
                    @endif
                </nav>

                <div class="sidebar-profile px-4 py-3 border-t-2 border-gray-200 dark:border-gray-700">
                    <div class="relative">
                        <button id="profileDropdownBtn" class="w-full flex items-center space-x-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg p-2 transition-colors">
                            @if(Auth::user()->role === 'guru' && Auth::user()->guru && Auth::user()->guru->foto)
                                <img src="{{ asset('storage/' . Auth::user()->guru->foto) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @elseif(Auth::user()->role === 'siswa' && Auth::user()->siswa && Auth::user()->siswa->foto)
                                <img src="{{ asset('storage/' . Auth::user()->siswa->foto) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @elseif(Auth::user()->role === 'admin' && Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800 dark:text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <i class="fas fa-ellipsis-v text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-200 transition-colors"></i>
                        </button>

                        <div id="profileDropdown" class="absolute bottom-full left-0 right-0 mb-2 w-full bg-white dark:bg-gray-800 rounded-lg shadow-lg opacity-0 invisible transition-all duration-200 z-50 border border-gray-200 dark:border-gray-700">
                            <a href="{{ route('users.profile') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-t-lg">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-cog mr-2"></i>
                                <span>Edit Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-200 dark:border-gray-700">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-b-lg">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div id="mainContent" class="main-content flex-1 overflow-auto flex flex-col">

                <div class="bg-white dark:bg-gray-800 shadow-sm p-4 flex items-center justify-between">

                    <div class="flex items-center space-x-4">

                        <button id="mobileMenuBtn" class="text-gray-600 dark:text-gray-300 md:hidden">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <button id="sidebarToggleBtn" class="ds-icon-button ds-icon-button--l ds-icon-button--sizing-icon hidden md:flex items-center justify-center" tabindex="0" role="button" aria-disabled="false" title="Toggle Sidebar">
                            <div class="ds-icon-button__hover-bg"></div>
                            <div class="ds-icon">
                                <svg id="sidebarToggleIcon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" class="transition-transform duration-300">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.67272 0.522827C10.8339 0.522827 11.76 0.522701 12.4963 0.60248C13.2453 0.683644 13.8789 0.854235 14.4264 1.25196C14.7504 1.48738 15.0355 1.77246 15.2709 2.09648C15.6686 2.64392 15.8392 3.27756 15.9204 4.02653C16.0002 4.76289 16 5.68894 16 6.85013V9.14985C16 10.311 16.0002 11.2371 15.9204 11.9734C15.8392 12.7224 15.6686 13.3561 15.2709 13.9035C15.0355 14.2275 14.7504 14.5126 14.4264 14.748C13.8789 15.1457 13.2453 15.3163 12.4963 15.3975C11.76 15.4773 10.8339 15.4772 9.67272 15.4772H6.3273C5.16611 15.4772 4.24006 15.4773 3.50371 15.3975C2.75474 15.3163 2.1211 15.1457 1.57366 14.748C1.24963 14.5126 0.964549 14.2275 0.729131 13.9035C0.331407 13.3561 0.160817 12.7224 0.0796529 11.9734C-0.000126137 11.2371 1.25338e-09 10.311 1.25338e-09 9.14985V6.85013C1.25329e-09 5.68894 -0.000126137 4.76289 0.0796529 4.02653C0.160817 3.27756 0.331407 2.64392 0.729131 2.09648C0.964549 1.77246 1.24963 1.48738 1.57366 1.25196C2.1211 0.854235 2.75474 0.683644 3.50371 0.60248C4.24006 0.522701 5.16611 0.522827 6.3273 0.522827H9.67272ZM5.54303 1.88714V14.1118C5.78636 14.1128 6.04709 14.1169 6.3273 14.1169H9.67272C10.8639 14.1169 11.7032 14.1164 12.3493 14.0465C12.9824 13.9779 13.3497 13.8494 13.6268 13.6482C13.8354 13.4966 14.0195 13.3125 14.1711 13.1039C14.3723 12.8268 14.5007 12.4595 14.5693 11.8264C14.6393 11.1803 14.6398 10.341 14.6398 9.14985V6.85013C14.6398 5.65895 14.6393 4.81965 14.5693 4.17359C14.5007 3.54047 14.3723 3.17317 14.1711 2.89608C14.0195 2.68746 13.8354 2.50335 13.6268 2.35178C13.3497 2.15059 12.9824 2.02211 12.3493 1.95352C11.7032 1.88356 10.8639 1.88305 9.67272 1.88305H6.3273C6.04709 1.88305 5.78636 1.88618 5.54303 1.88714ZM4.1828 1.91165C3.99125 1.92158 3.8148 1.93575 3.65076 1.95352C3.01764 2.02211 2.65034 2.15059 2.37325 2.35178C2.16463 2.50335 1.98052 2.68746 1.82895 2.89608C1.62776 3.17317 1.49928 3.54047 1.43069 4.17359C1.36074 4.81965 1.36023 5.65895 1.36023 6.85013V9.14985C1.36023 10.341 1.36074 11.1803 1.43069 11.8264C1.49928 12.4595 1.62776 12.8268 1.82895 13.1039C1.98052 13.3125 2.16463 13.4966 2.37325 13.6482C2.65034 13.8494 3.01764 13.9779 3.65076 14.0465C3.81478 14.0642 3.99127 14.0774 4.1828 14.0873V1.91165Z" fill="currentColor"></path>
                                </svg>
                            </div>
                            <div class="ds-focus-ring"></div>
                        </button>
                    </div>

                    <div class="flex items-center space-x-4">

                        <button id="darkModeToggle" class="VPSwitch VPSwitchAppearance" type="button" role="switch" title="Switch to light theme" aria-checked="true">
                            <span class="check">
                                <span class="icon">
                                    <span class="vpi-sun sun"></span>
                                    <span class="vpi-moon moon"></span>
                                </span>
                            </span>
                        </button>
                    </div>
                </div>

                <main class="flex-1 overflow-auto p-4 md:p-6">

                    @if(session('success'))
                        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                                <span class="text-green-500">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('error') }}</span>
                            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                                <span class="text-red-500">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="mb-4 bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('warning') }}</span>
                            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                                <span class="text-yellow-500">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="mb-4 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative" role="alert">
                            <span class="block sm:inline">{{ session('info') }}</span>
                            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove()">
                                <span class="text-blue-500">&times;</span>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <div id="mobileMenu" class="fixed inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-black opacity-50" onclick="closeMobileMenu()"></div>
            <div class="absolute inset-y-0 left-0 w-64 bg-white dark:bg-gray-800 shadow-lg flex flex-col h-full">

                <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 flex items-center justify-center">
                                @if(\App\Models\Setting::get('school_logo'))
                                    <img src="{{ asset('storage/' . \App\Models\Setting::get('school_logo')) }}" 
                                         alt="Logo Sekolah" 
                                         class="w-10 h-10 rounded-lg object-cover">
                                @else
                                    <i class="fas fa-school text-white text-xl"></i>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800 dark:text-white truncate" style="max-width: 120px;">
                                    {{ \App\Models\Setting::get('app_short_name', 'Admin Sekolah') }}
                                </h2>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate" style="max-width: 120px;">
                                    {{ Str::limit(\App\Models\Setting::get('school_description', 'Sistem Informasi'), 15) }}
                                </p>
                            </div>
                        </div>
                        <button id="closeMobileMenu" class="text-gray-600 dark:text-gray-300">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <nav class="mobile-nav p-4 space-y-1 flex-1 overflow-y-auto">
                    <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-tachometer-alt w-6 mr-3"></i>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('guru.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('guru.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-chalkboard-teacher w-6 mr-3"></i>
                        <span>Data Guru</span>
                    </a>

                    <a href="{{ route('siswa.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('siswa.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-user-graduate w-6 mr-3"></i>
                        <span>Data Siswa</span>
                    </a>

                    <a href="{{ route('kelas.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('kelas.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-school w-6 mr-3"></i>
                        <span>Data Kelas</span>
                    </a>

                    <a href="{{ route('mapel.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('mapel.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-book w-6 mr-3"></i>
                        <span>Mata Pelajaran</span>
                    </a>

                    <a href="{{ route('jadwal.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('jadwal.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-calendar-alt w-6 mr-3"></i>
                        <span>Jadwal Pelajaran</span>
                    </a>

                    <a href="{{ route('laporan.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('laporan.*') ? 'bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                        <i class="fas fa-file-alt w-6 mr-3"></i>
                        <span>Laporan</span>
                    </a>

                    <div class="sidebar-profile px-4 py-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="relative">
                            <button id="profileDropdownBtnMobile" class="w-full flex items-center space-x-3 text-left hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg p-2 transition-colors">
                            @if(Auth::user()->role === 'guru' && Auth::user()->guru && Auth::user()->guru->foto)
                                <img src="{{ asset('storage/' . Auth::user()->guru->foto) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @elseif(Auth::user()->role === 'siswa' && Auth::user()->siswa && Auth::user()->siswa->foto)
                                <img src="{{ asset('storage/' . Auth::user()->siswa->foto) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @elseif(Auth::user()->role === 'admin' && Auth::user()->avatar)
                                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                                     alt="Avatar" 
                                     class="w-8 h-8 rounded-full object-cover">
                            @else
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-800 dark:text-white">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ ucfirst(Auth::user()->role) }}</p>
                            </div>
                            <i class="fas fa-ellipsis-v text-gray-500 dark:text-gray-400 group-hover:text-gray-700 dark:group-hover:text-gray-200 transition-colors"></i>
                        </button>

                        <div id="profileDropdownMobile" class="absolute bottom-full left-0 right-0 mb-2 w-full bg-white dark:bg-gray-800 rounded-lg shadow-lg opacity-0 invisible transition-all duration-200 z-50 border border-gray-200 dark:border-gray-700">
                            <a href="{{ route('users.profile') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-t-lg">
                                <i class="fas fa-user-circle mr-2"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                                <i class="fas fa-cog mr-2"></i>
                                <span>Edit Profil</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-200 dark:border-gray-700">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-b-lg">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else

        @yield('content')
    @endauth

    @stack('scripts')

    <script>
    // Initialize dark mode on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing dark mode...');

        // Dark Mode Toggle - VitePress Complete
        const darkModeToggle = document.getElementById('darkModeToggle');
        const html = document.documentElement;

        console.log('Elements found:', { darkModeToggle: !!darkModeToggle });

        // Function to apply theme
        function applyTheme(isDark) {
            console.log('Applying theme:', isDark ? 'dark' : 'light');

            if (isDark) {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
                if (darkModeToggle) {
                    darkModeToggle.setAttribute('aria-checked', 'true');
                    darkModeToggle.setAttribute('title', 'Switch to light theme');
                }
                console.log('Dark mode enabled');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
                if (darkModeToggle) {
                    darkModeToggle.setAttribute('aria-checked', 'false');
                    darkModeToggle.setAttribute('title', 'Switch to dark theme');
                }
                console.log('Light mode enabled');
            }

            // Force browser repaint
            void html.offsetHeight;
        }

        // Check saved theme or system preference
        const savedTheme = localStorage.getItem('theme');
        console.log('Saved theme:', savedTheme);

        if (savedTheme === 'dark') {
            applyTheme(true);
        } else if (savedTheme === 'light') {
            applyTheme(false);
        } else {
            // Check system preference
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            console.log('System prefers dark:', prefersDark);
            applyTheme(prefersDark);
        }

        // Toggle dark mode on button click
        if (darkModeToggle) {
            darkModeToggle.addEventListener('click', function(e) {
                console.log('Dark mode button clicked');
                e.preventDefault();
                const isDark = html.classList.contains('dark');
                console.log('Currently dark:', isDark, 'Toggling to:', !isDark);
                applyTheme(!isDark);
            });
            console.log('Dark mode event listener attached');
        } else {
            console.error('Dark mode toggle button not found!');
        }

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMobileMenu = document.getElementById('closeMobileMenu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.remove('hidden');
            });

            if (closeMobileMenu) {
                closeMobileMenu.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                });
            }

            // Close menu when clicking outside
            mobileMenu.addEventListener('click', (e) => {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.add('hidden');
                }
            });
        }

        // Sidebar Toggle
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarToggleIcon = document.getElementById('sidebarToggleIcon');
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');

        if (sidebarToggleBtn && sidebar && mainContent) {
            sidebarToggleBtn.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');

                // No rotation - keep icon static

                // Save state to localStorage
                const isCollapsed = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', isCollapsed);
            });

            // Restore state from localStorage
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
            }
        }

        // Profile Dropdown Click Handler
        const profileDropdownBtn = document.getElementById('profileDropdownBtn');
        const profileDropdown = document.getElementById('profileDropdown');
        const profileDropdownBtnMobile = document.getElementById('profileDropdownBtnMobile');
        const profileDropdownMobile = document.getElementById('profileDropdownMobile');

        function toggleDropdown(dropdown) {
            // Close all dropdowns first
            if (profileDropdown && dropdown !== profileDropdown) {
                profileDropdown.classList.remove('opacity-100', 'visible');
                profileDropdown.classList.add('opacity-0', 'invisible');
            }
            if (profileDropdownMobile && dropdown !== profileDropdownMobile) {
                profileDropdownMobile.classList.remove('opacity-100', 'visible');
                profileDropdownMobile.classList.add('opacity-0', 'invisible');
            }

            // Toggle current dropdown
            if (dropdown.classList.contains('opacity-0')) {
                dropdown.classList.remove('opacity-0', 'invisible');
                dropdown.classList.add('opacity-100', 'visible');
            } else {
                dropdown.classList.remove('opacity-100', 'visible');
                dropdown.classList.add('opacity-0', 'invisible');
            }
        }

        // Desktop profile dropdown
        if (profileDropdownBtn && profileDropdown) {
            profileDropdownBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleDropdown(profileDropdown);
            });
        }

        // Mobile profile dropdown
        if (profileDropdownBtnMobile && profileDropdownMobile) {
            profileDropdownBtnMobile.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                toggleDropdown(profileDropdownMobile);
            });
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function() {
            if (profileDropdown) {
                profileDropdown.classList.remove('opacity-100', 'visible');
                profileDropdown.classList.add('opacity-0', 'invisible');
            }
            if (profileDropdownMobile) {
                profileDropdownMobile.classList.remove('opacity-100', 'visible');
                profileDropdownMobile.classList.add('opacity-0', 'invisible');
            }
        });

        // Show any flash messages
        const flashMessage = document.querySelector('[data-flash-message]');
        if (flashMessage) {
            window.showNotification(flashMessage.textContent, flashMessage.dataset.flashType || 'info');
        }

        // Auto-hide flash messages after 5 seconds
        document.querySelectorAll('[role="alert"]').forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => {
                    alert.remove();
                }, 500);
            }, 5000);
        });

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.classList.add('hidden');
            }, 5000);
        });
    });
    </script>

    @include('components.credit')
</body>
</html>