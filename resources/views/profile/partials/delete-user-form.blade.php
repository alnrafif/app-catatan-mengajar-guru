<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
            Hapus Akun
        </h2>

        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen. Sebelum menghapus akun Anda, harap unduh data atau informasi apa pun yang ingin Anda pertahankan.
        </p>
    </header>

    <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                    Peringatan: Tindakan ini tidak dapat dibatalkan
                </h3>
                <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                    <p>Menghapus akun akan:</p>
                    <ul class="list-disc list-inside mt-1 space-y-1">
                        <li>Menghapus semua data Anda secara permanen</li>
                        <li>Menghapus akses ke sistem</li>
                        <li>Tidak dapat dipulihkan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun Anda? Tindakan ini tidak dapat dibatalkan.')" class="mt-6">
        @csrf
        @method('delete')

        <div class="mt-4">
            <label for="delete_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Konfirmasi Password</label>
            <input type="password" id="delete_password" name="password" 
                   class="mt-1 block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-red-500" 
                   placeholder="Masukkan password untuk konfirmasi" required>
            @error('password')
                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6 flex justify-end">
            <a href="{{ route('users.profile') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                Batal
            </a>
            <button type="submit" class="ml-3 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-trash mr-2"></i>
                Hapus Akun
            </button>
        </div>
    </form>
</section>
