<!DOCTYPE html>
<html lang="id" class="{{ session('dark_mode') ? 'dark' : '' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hover-card {
            transition: all 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 min-h-screen transition-colors duration-300">
    <div class="container mx-auto px-4 py-8">
        
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                        Selamat Datang, <span class="text-blue-600 dark:text-blue-400">Administrator!</span>
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">
                        Anda login sebagai <span class="font-semibold text-purple-600 dark:text-purple-400">Administrator</span>
                    </p>
                </div>
                
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    
                    <button id="darkModeToggle" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-white dark:bg-gray-800 shadow-sm hover:shadow-md transition-shadow duration-200">
                        <i id="darkModeIcon" class="fas fa-moon text-gray-600 dark:text-yellow-400"></i>
                        <span id="darkModeText" class="text-sm font-medium text-gray-700 dark:text-gray-300">Dark Mode</span>
                    </button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-2 px-4 py-2 rounded-lg bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-900/30 transition-colors duration-200">
                            <i class="fas fa-sign-out-alt"></i>
                            <span class="text-sm font-medium">Logout</span>
                        </button>
                    </form>
                </div>
            </div>

            <div class="mt-6">
                <div class="inline-flex items-center px-4 py-2 rounded-full bg-blue-50 dark:bg-blue-900/20">
                    <i class="fas fa-clock text-blue-600 dark:text-blue-400 mr-2"></i>
                    <span class="text-sm text-blue-700 dark:text-blue-300">
                        Last login: {{ now()->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover-card fade-in p-6">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-chalkboard-teacher text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Guru</p>
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">42</h3>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span class="text-sm font-medium">+2 bulan ini</span>
                    </div>
                    <a href="{{ route('guru.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                        Lihat detail →
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover-card fade-in p-6" style="animation-delay: 100ms">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-user-graduate text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Siswa</p>
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">1,245</h3>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <i class="fas fa-arrow-up mr-1"></i>
                        <span class="text-sm font-medium">+12% bulan lalu</span>
                    </div>
                    <a href="{{ route('siswa.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                        Lihat detail →
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover-card fade-in p-6" style="animation-delay: 200ms">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-school text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Kelas</p>
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">36</h3>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <div class="flex items-center text-red-600 dark:text-red-400">
                        <i class="fas fa-exclamation-circle mr-1"></i>
                        <span class="text-sm font-medium">2 kelas tidak aktif</span>
                    </div>
                    <a href="{{ route('kelas.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                        Lihat detail →
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover-card fade-in p-6" style="animation-delay: 300ms">
                <div class="flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center shadow-md">
                        <i class="fas fa-calendar-alt text-white text-2xl"></i>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Jadwal</p>
                        <h3 class="text-3xl font-bold text-gray-800 dark:text-white mt-1">156</h3>
                    </div>
                </div>
                <div class="mt-6 flex items-center justify-between">
                    <div class="flex items-center text-green-600 dark:text-green-400">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span class="text-sm font-medium">Semua aktif</span>
                    </div>
                    <a href="{{ route('jadwal.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium">
                        Lihat detail →
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover-card">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                        Quick Actions
                    </h2>
                    <span class="text-sm text-gray-500 dark:text-gray-400">Akses cepat</span>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    
                    <a href="#" 
                       onclick="showNotification('Fitur Tambah Guru akan segera hadir!')"
                       class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-900/10 hover:from-blue-100 hover:to-blue-200 dark:hover:from-blue-900/30 dark:hover:to-blue-900/20 transition-all duration-200 hover-card">
                        <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-user-plus text-blue-600 dark:text-blue-400 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Guru</span>
                    </a>

                    <a href="#" 
                       onclick="showNotification('Fitur Tambah Siswa akan segera hadir!')"
                       class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-900/10 hover:from-green-100 hover:to-green-200 dark:hover:from-green-900/30 dark:hover:to-green-900/20 transition-all duration-200 hover-card">
                        <div class="w-12 h-12 bg-green-100 dark:bg-green-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-user-graduate text-green-600 dark:text-green-400 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Tambah Siswa</span>
                    </a>

                    <a href="#" 
                       onclick="showNotification('Fitur Buat Jadwal akan segera hadir!')"
                       class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-900/10 hover:from-purple-100 hover:to-purple-200 dark:hover:from-purple-900/30 dark:hover:to-purple-900/20 transition-all duration-200 hover-card">
                        <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-calendar-plus text-purple-600 dark:text-purple-400 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Buat Jadwal</span>
                    </a>

                    <a href="{{ route('laporan.export') }}" 
                       class="group flex flex-col items-center p-4 rounded-xl bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-900/10 hover:from-orange-100 hover:to-orange-200 dark:hover:from-orange-900/30 dark:hover:to-orange-900/20 transition-all duration-200 hover-card">
                        <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/40 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform duration-200">
                            <i class="fas fa-file-export text-orange-600 dark:text-orange-400 text-xl"></i>
                        </div>
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-300 text-center">Export Laporan</span>
                    </a>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover-card">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white">
                        <i class="fas fa-history text-purple-500 mr-2"></i>
                        Aktivitas Terbaru
                    </h2>
                    <a href="{{ route('histori.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                        Lihat semua →
                    </a>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-user-plus text-blue-600 dark:text-blue-400"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-gray-700 dark:text-gray-300 text-sm md:text-base">Budi Santoso mendaftar sebagai guru</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">2 jam yang lalu</p>
                        </div>
                        <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                    </div>
                    
                    <div class="flex items-start p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-file-import text-green-600 dark:text-green-400"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-gray-700 dark:text-gray-300 text-sm md:text-base">Data siswa berhasil diimport</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kemarin, 14:30</p>
                        </div>
                        <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                    </div>
                    
                    <div class="flex items-start p-3 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors duration-200">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-calendar-check text-purple-600 dark:text-purple-400"></i>
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-gray-700 dark:text-gray-300 text-sm md:text-base">Jadwal semester baru dibuat</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">3 hari yang lalu</p>
                        </div>
                        <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 hover-card">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">
                <i class="fas fa-server text-gray-500 mr-2"></i>
                Status Sistem
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 transition-colors duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Database</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">Online</h4>
                        </div>
                        <div class="relative">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-database text-green-600 dark:text-green-400 text-xl"></i>
                            </div>
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                        </div>
                    </div>
                    <div class="flex items-center text-green-600 dark:text-green-400 text-sm">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>Semua sistem berjalan normal</span>
                    </div>
                </div>

                <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-yellow-300 dark:hover:border-yellow-700 transition-colors duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Storage</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">1.2 GB / 10 GB</h4>
                        </div>
                        <div class="relative">
                            <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-hdd text-yellow-600 dark:text-yellow-400 text-xl"></i>
                            </div>
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-yellow-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
                            <span>12% digunakan</span>
                            <span>88% tersedia</span>
                        </div>
                        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 12%"></div>
                        </div>
                    </div>
                </div>

                <div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-700 transition-colors duration-200">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Users Online</p>
                            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">3 Active</h4>
                        </div>
                        <div class="relative">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-users text-blue-600 dark:text-blue-400 text-xl"></i>
                            </div>
                            <div class="absolute -top-1 -right-1 w-4 h-4 bg-blue-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="flex -space-x-2">
                            <div class="w-8 h-8 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                            <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-emerald-500 rounded-full border-2 border-white dark:border-gray-800"></div>
                        </div>
                        <span class="text-sm text-gray-600 dark:text-gray-400 ml-2">Aktif sekarang</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="notification" class="fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50">
        <div class="bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg max-w-sm">
            <div class="flex items-center">
                <i class="fas fa-info-circle mr-3"></i>
                <div>
                    <p id="notification-message" class="font-medium"></p>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Dark Mode Toggle
    const darkModeToggle = document.getElementById('darkModeToggle');
    const darkModeIcon = document.getElementById('darkModeIcon');
    const darkModeText = document.getElementById('darkModeText');
    const html = document.documentElement;

    // Check saved theme
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        html.classList.add('dark');
        updateDarkModeUI(true);
    }

    darkModeToggle.addEventListener('click', () => {
        html.classList.toggle('dark');
        const isDark = html.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        updateDarkModeUI(isDark);
    });

    function updateDarkModeUI(isDark) {
        if (isDark) {
            darkModeIcon.className = 'fas fa-sun text-yellow-400';
            darkModeText.textContent = 'Light Mode';
        } else {
            darkModeIcon.className = 'fas fa-moon text-gray-600';
            darkModeText.textContent = 'Dark Mode';
        }
    }

    // Notification System
    function showNotification(message) {
        const notification = document.getElementById('notification');
        const messageEl = document.getElementById('notification-message');
        
        messageEl.textContent = message;
        notification.classList.remove('translate-x-full');
        
        setTimeout(() => {
            notification.classList.add('translate-x-full');
        }, 3000);
    }

    // Add animation delay to cards
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.fade-in');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 100}ms`;
        });
        
        // Show welcome message
        setTimeout(() => {
            showNotification('Selamat datang di Dashboard Admin Sekolah!');
        }, 1000);
    });
    </script>
</body>
</html>