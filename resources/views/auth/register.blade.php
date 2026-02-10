<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50 dark:from-gray-900 dark:to-gray-800 p-4">
        <div class="max-w-md w-full">

            <div class="text-center mb-8">
                <div class="inline-block p-4 bg-gradient-to-r from-purple-500 to-blue-500 rounded-2xl shadow-lg mb-4">
                    <i class="fas fa-user-plus text-white text-4xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                    Buat Akun<span class="text-purple-600 dark:text-purple-400">Baru</span>
                </h1>
                <p class="text-gray-600 dark:text-gray-300 mt-2">
                    Daftarkan akun guru/admin baru
                </p>
            </div>

            <div class="soft-ui-card p-8">
                <h2 class="text-2xl font-bold text-center text-gray-800 dark:text-white mb-6">
                    Form Pendaftaran
                </h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-user mr-2"></i>Nama Lengkap
                        </label>
                        <input type="text" name="name" :value="old('name')" required autofocus
                               class="soft-form-input w-full"
                               placeholder="Nama lengkap sesuai ijazah" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-id-card mr-2"></i>NIP (Opsional)
                        </label>
                        <input type="text" name="nip" :value="old('nip')"
                               class="soft-form-input w-full"
                               placeholder="18 digit NIP" />
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            * Kosongkan jika bukan guru
                        </p>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-envelope mr-2"></i>Alamat Email
                        </label>
                        <input type="email" name="email" :value="old('email')" required
                               class="soft-form-input w-full"
                               placeholder="email@sekolah.id" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-lock mr-2"></i>Password
                        </label>
                        <input type="password" name="password" required autocomplete="new-password"
                               class="soft-form-input w-full"
                               placeholder="Minimal 8 karakter" />
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-lock mr-2"></i>Konfirmasi Password
                        </label>
                        <input type="password" name="password_confirmation" required
                               class="soft-form-input w-full"
                               placeholder="Ulangi password" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-user-tag mr-2"></i>Jenis Akun
                        </label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-purple-500">
                                <input type="radio" name="role" value="guru" class="text-purple-600" checked>
                                <div class="ml-3">
                                    <div class="font-medium text-gray-800 dark:text-gray-200">Guru</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Untuk pengajar</div>
                                </div>
                            </label>
                            <label class="flex items-center p-4 border-2 border-gray-200 dark:border-gray-700 rounded-lg cursor-pointer hover:border-purple-500">
                                <input type="radio" name="role" value="admin" class="text-purple-600">
                                <div class="ml-3">
                                    <div class="font-medium text-gray-800 dark:text-gray-200">Admin</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Untuk administrator</div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="terms" required
                                   class="rounded border-gray-300 text-purple-600 shadow-sm focus:ring-purple-500 dark:border-gray-600 dark:bg-gray-700">
                            <span class="ml-2 text-sm text-gray-600 dark:text-gray-400">
                                Saya menyetujui
                                <a href="#" class="text-purple-600 dark:text-purple-400 hover:text-purple-500">
                                    syarat dan ketentuan
                                </a>
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="btn-soft-primary w-full py-3 text-lg">
                        <i class="fas fa-user-plus mr-2"></i> Daftar Sekarang
                    </button>

                    <div class="mt-6 text-center">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-medium text-purple-600 dark:text-purple-400 hover:text-purple-500">
                                Masuk disini
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <div class="mt-8 text-center">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    © 2024 Kegiatan Mengajar Guru. All rights reserved.
                </p>
            </div>
        </div>
    </div>

    <div class="absolute top-4 right-4">
        <button id="themeToggleRegister" class="theme-toggle-btn">
            <i class="fas fa-sun theme-icon-light"></i>
            <i class="fas fa-moon theme-icon-dark"></i>
        </button>
    </div>

    <script>
        // Theme toggle for register page
        document.getElementById('themeToggleRegister').addEventListener('click', function() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });

        // Set initial theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        });
    </script>
</x-guest-layout>