<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard Guru
                </h2>
                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                    NIP: {{ $user->nip }} | {{ $user->email }}
                </p>
            </div>
            <div class="flex space-x-2">
                <button class="btn-soft-primary text-sm py-2 px-4">
                    <i class="fas fa-plus mr-1"></i> Catatan Baru
                </button>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="soft-ui-card p-6 mb-6">
                <div class="flex flex-col md:flex-row md:items-center">
                    <div class="flex items-center mb-4 md:mb-0">
                        <div class="w-20 h-20 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl flex items-center justify-center">
                            @if($user->avatar)
                                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="w-16 h-16 rounded-full">
                            @else
                                <span class="text-2xl font-bold text-white">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">
                                Selamat {{ now()->hour < 12 ? 'Pagi' : (now()->hour < 15 ? 'Siang' : (now()->hour < 19 ? 'Sore' : 'Malam')) }}, {{ $user->name }}!
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mt-1">
                                {{ now()->translatedFormat('l, d F Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="md:ml-auto mt-4 md:mt-0">
                        <div class="flex space-x-3">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-600 dark:text-purple-400">{{ $stats['total_mengajar'] }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Total Mengajar</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-600 dark:text-green-400">{{ $stats['rata_kehadiran'] }}%</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">Rata² Kehadiran</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="soft-ui-card p-6 mb-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                        <i class="fas fa-calendar-day mr-2"></i>Jadwal Hari Ini
                    </h3>
                    <span class="soft-ui-badge">
                        <i class="fas fa-clock mr-1"></i> {{ count($jadwal_hari_ini) }} Kelas
                    </span>
                </div>
                
                <div class="space-y-4">
                    @foreach($jadwal_hari_ini as $index => $jadwal)
                    <div class="flex items-center p-4 bg-gray-50 dark:bg-gray-800/50 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700/50 transition-colors">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                            <span class="text-white font-bold">{{ $index + 1 }}</span>
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold text-gray-800 dark:text-white">{{ $jadwal['kelas'] }}</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $jadwal['mapel'] }}</p>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-800 dark:text-white">{{ $jadwal['jam'] }}</div>
                            <div class="mt-1">
                                <button class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                                    <i class="fas fa-pen mr-1"></i> Catatan
                                </button>
                                <button class="text-sm text-green-600 dark:text-green-400 hover:text-green-700 dark:hover:text-green-300 ml-3">
                                    <i class="fas fa-clipboard-check mr-1"></i> Kehadiran
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="mt-6 text-center">
                    <a href="#" class="text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300 font-medium">
                        <i class="fas fa-calendar-alt mr-2"></i>Lihat Jadwal Lengkap
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                
                <div class="soft-ui-card p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-chalkboard text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Mengajar</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['total_mengajar'] }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">pertemuan bulan ini</p>
                        </div>
                    </div>
                </div>

                <div class="soft-ui-card p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-check text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kehadiran Rata-rata</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['rata_kehadiran'] }}%</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">dari total siswa</p>
                        </div>
                    </div>
                </div>

                <div class="soft-ui-card p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-sticky-note text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Catatan Bulan Ini</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['catatan_bulan'] }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">dokumen tersimpan</p>
                        </div>
                    </div>
                </div>

                <div class="soft-ui-card p-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-amber-500 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Siswa Aktif</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['siswa_aktif'] }}</h4>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">di kelas Anda</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="soft-ui-card p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">
                        <i class="fas fa-bolt mr-2"></i>Quick Actions
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="#" class="flex flex-col items-center justify-center p-4 bg-gray-50 dark:bg-gray-800 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-clipboard-check text-green-600 dark:text-green-400 text-lg"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Kehadiran Siswa</span>
                        </a>
                        <a href="#" class="flex flex-col items-center justify-center p-4 bg-gray-50 dark:bg-gray-800 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-calendar-alt text-purple-600 dark:text-purple-400 text-lg"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Jadwal Saya</span>
                        </a>
                        <a href="#" class="flex flex-col items-center justify-center p-4 bg-gray-50 dark:bg-gray-800 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center mb-3">
                                <i class="fas fa-file-export text-orange-600 dark:text-orange-400 text-lg"></i>
                            </div>
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Laporan Bulanan</span>
                        </a>
                    </div>
                </div>

                <div class="soft-ui-card p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white">
                            <i class="fas fa-history mr-2"></i>Catatan Terbaru
                        </h3>
                        <a href="{{ route('histori.index') }}" class="text-sm text-purple-600 dark:text-purple-400 hover:text-purple-700 dark:hover:text-purple-300">
                            Lihat Semua
                        </a>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                            <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                                <i class="fas fa-book text-blue-600 dark:text-blue-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <h4 class="font-medium text-gray-800 dark:text-white">Persamaan Kuadrat</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">X IPA 1 • 2 jam yang lalu</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                            <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                                <i class="fas fa-flask text-green-600 dark:text-green-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <h4 class="font-medium text-gray-800 dark:text-white">Titrasi Asam Basa</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">X IPA 2 • Kemarin</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                            <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                                <i class="fas fa-calculator text-purple-600 dark:text-purple-400"></i>
                            </div>
                            <div class="ml-3 flex-1">
                                <h4 class="font-medium text-gray-800 dark:text-white">Turunan Fungsi</h4>
                                <p class="text-sm text-gray-600 dark:text-gray-400">XI IPS 1 • 2 hari lalu</p>
                            </div>
                            <button class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>