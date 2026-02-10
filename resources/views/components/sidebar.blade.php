<div class="flex h-full flex-col sidebar-scrollbar overflow-y-auto">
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

        // Debug: Log permission values
        \Log::info('Sidebar permissions: ' . json_encode($permissions));
    @endphp

    <div class="flex h-16 shrink-0 items-center border-b border-gray-200 dark:border-gray-700 px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
            <div class="w-10 h-10 flex items-center justify-center">

                <img src="{{ asset('storage/settings/ibWhtWLJW9vasqBgl0SQ9JVrdaLS3AmVOQCfsrqt.png') }}" 
                     alt="Logo Sekolah" 
                     class="w-10 h-10 rounded-lg object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'; console.log('Logo error dengan hard-coded URL');">
                <div class="w-10 h-10 rounded-lg flex items-center justify-center bg-gray-100 dark:bg-gray-700" style="display:none;">
                    <i class="fas fa-chalkboard-teacher text-gray-600 dark:text-gray-400 text-lg"></i>
                </div>
            </div>
            <div>
                <span class="text-lg font-bold text-gray-800 dark:text-white">
                    Kegiatan<span class="text-purple-600 dark:text-purple-400">Guru</span>
                </span>
                <p class="text-xs text-gray-500 dark:text-gray-400">v1.0</p>
            </div>
        </a>

        @if($mobile)

        <button @click="sidebarOpen = false" class="ml-auto text-gray-500 dark:text-gray-400">
            <i class="fas fa-times"></i>
        </button>
        @endif
    </div>

    <div class="border-b border-gray-200 dark:border-gray-700 px-6 py-4">
        <div class="flex items-center">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-blue-500 rounded-xl flex items-center justify-center">
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full">
                @else
                    <span class="text-xl font-bold text-white">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                @endif
            </div>
            <div class="ml-3">
                <div class="text-sm font-medium text-gray-800 dark:text-white truncate">{{ $user->name }}</div>
                <div class="text-xs text-gray-500 dark:text-gray-400">
                    @if($isAdmin)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                            <i class="fas fa-user-shield mr-1"></i> Administrator
                        </span>
                    @elseif($isGuru)
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                            <i class="fas fa-chalkboard-teacher mr-1"></i> Guru
                        </span>
                    @endif
                </div>
                @if($user->nip)
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">NIP: {{ $user->nip }}</div>
                @endif
            </div>
        </div>
    </div>

    <nav class="flex-1 space-y-1 px-4 py-6">

        @if($isAdmin || ($isGuru && isset($permissions['permission_dashboard']) && $permissions['permission_dashboard'] == '1'))
        <a href="{{ route('dashboard') }}" 
           class="{{ request()->routeIs('dashboard') ? 'nav-link-soft active' : 'nav-link-soft' }}">
            <i class="fas fa-tachometer-alt w-5 h-5 mr-3"></i>
            <span>Dashboard</span>
        </a>
        @endif

        @if($isGuru)

        <div class="px-3 py-2 text-xs text-red-500 bg-red-50 dark:bg-red-900/20 rounded">
            DEBUG: Kegiatan = {{ $permissions['permission_kegiatan'] ?? 'null' }}, 
            Absensi = {{ $permissions['permission_absensi'] ?? 'null' }}, 
            History = {{ $permissions['permission_histori'] ?? 'null' }}
        </div>
        <div class="pt-4">
            <h3 class="px-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                <i class="fas fa-chalkboard-teacher mr-2"></i>Menu Guru
            </h3>
            <div class="mt-2 space-y-1">
                @if($permissions['permission_kegiatan'] == '1')
                <a href="{{ route('kegiatan.index') }}" class="{{ request()->routeIs('kegiatan.*') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-book-open w-5 h-5 mr-3"></i>
                    <span>Kegiatan Mengajar</span>
                </a>
                @endif
                @if($permissions['permission_kegiatan'] == '1')
                <a href="{{ route('kegiatan.create.manual') }}" class="{{ request()->routeIs('kegiatan.create.manual') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-plus-circle w-5 h-5 mr-3"></i>
                    <span>Buat Kegiatan Manual</span>
                </a>
                @endif
                @if($permissions['permission_jadwal'] == '1')
                <a href="{{ route('jadwal.my-schedule') }}" class="{{ request()->routeIs('jadwal.*') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-calendar-alt w-5 h-5 mr-3"></i>
                    <span>Jadwal Mengajar</span>
                </a>
                @endif
                @if($permissions['permission_absensi'] == '1')
                <a href="{{ route('absensi.index') }}" class="{{ request()->routeIs('absensi.*') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-clipboard-check w-5 h-5 mr-3"></i>
                    <span>Kehadiran Siswa</span>
                </a>
                @endif
                @if($permissions['permission_histori'] == '1')
                <a href="{{ route('kegiatan.history') }}" class="{{ request()->routeIs('kegiatan.history') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-history w-5 h-5 mr-3"></i>
                    <span>Riwayat Mengajar</span>
                </a>
                @endif
                @if($permissions['permission_laporan'] == '1')
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-file-export w-5 h-5 mr-3"></i>
                    <span>Laporan Bulanan</span>
                </a>
                @endif
            </div>
        </div>
        @endif

        @if($isAdmin)

        <div class="pt-4">
            <h3 class="px-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                <i class="fas fa-user-shield mr-2"></i>Menu Admin
            </h3>
            <div class="mt-2 space-y-1">
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-chalkboard-teacher w-5 h-5 mr-3"></i>
                    <span>Data Guru</span>
                </a>
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-user-graduate w-5 h-5 mr-3"></i>
                    <span>Data Siswa</span>
                </a>
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-school w-5 h-5 mr-3"></i>
                    <span>Data Kelas</span>
                </a>
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-calendar-alt w-5 h-5 mr-3"></i>
                    <span>Jadwal Mengajar</span>
                </a>
                <a href="#" class="nav-link-soft">
                    <i class="fas fa-cog w-5 h-5 mr-3"></i>
                    <span>Pengaturan</span>
                </a>
            </div>
        </div>
        @endif

        <div class="pt-4">
            <h3 class="px-3 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                <i class="fas fa-cog mr-2"></i>Pengaturan
            </h3>
            <div class="mt-2 space-y-1">
                <a href="{{ route('profile.edit') }}" 
                   class="{{ request()->routeIs('profile.edit') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-user-circle w-5 h-5 mr-3"></i>
                    <span>Profil Saya</span>
                </a>
                <a href="{{ route('aktivitas.index') }}" 
                   class="{{ request()->routeIs('aktivitas.*') ? 'nav-link-soft active' : 'nav-link-soft' }}">
                    <i class="fas fa-history w-5 h-5 mr-3"></i>
                    <span>Riwayat Aktivitas</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="shrink-0 border-t border-gray-200 dark:border-gray-700 p-4">
        <div class="flex items-center justify-between">

            <div class="flex items-center">
                <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                <span class="text-xs text-gray-500 dark:text-gray-400">System Online</span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="text-xs text-gray-500 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400 transition-colors"
                        title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </div>
</div>