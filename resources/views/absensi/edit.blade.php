@extends('layouts.app')

@section('title', 'Edit Absensi Siswa')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Edit Absensi Siswa</h1>
            <p class="text-gray-600 dark:text-gray-400">Edit data kehadiran siswa</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('absensi.show', $absensi) }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-eye mr-2"></i>
                Lihat Detail
            </a>
            <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form action="{{ route('absensi.update', $absensi) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <div class="flex items-center space-x-4">
                    <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                        @if($absensi->siswa->foto)
                            <img src="{{ asset('storage/' . $absensi->siswa->foto) }}" alt="{{ $absensi->siswa->nama }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <i class="fas fa-user-graduate text-blue-600 dark:text-blue-400 text-xl"></i>
                        @endif
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-blue-800 dark:text-blue-200">{{ $absensi->siswa->nama }}</h4>
                        <p class="text-blue-700 dark:text-blue-300">NIS: {{ $absensi->siswa->nis }} | Kelas: {{ $absensi->kelas->nama_kelas }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar text-gray-400"></i>
                        </div>
                        <input type="date" 
                               id="tanggal" 
                               name="tanggal" 
                               value="{{ $absensi->tanggal->format('Y-m-d') }}"
                               required
                               max="{{ now()->format('Y-m-d') }}"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('tanggal')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Hari <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-calendar-day text-gray-400"></i>
                        </div>
                        <select id="hari" 
                                name="hari" 
                                required
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Pilih Hari</option>
                            @foreach(['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'] as $h)
                                <option value="{{ $h }}" {{ $absensi->hari == $h ? 'selected' : '' }}>
                                    {{ ucfirst($h) }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="status_kehadiran" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Status Kehadiran <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-info-circle text-gray-400"></i>
                        </div>
                        <select id="status_kehadiran" 
                                name="status_kehadiran" 
                                required
                                onchange="toggleKeterangan(this.value)"
                                class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @foreach($statusKehadiran as $status)
                                <option value="{{ $status }}" {{ $absensi->status_kehadiran == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status_kehadiran')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="jam_masuk" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jam Masuk
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sign-in-alt text-gray-400"></i>
                        </div>
                        <input type="time" 
                               id="jam_masuk" 
                               name="jam_masuk" 
                               value="{{ $absensi->jam_masuk }}"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('jam_masuk')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="jam_keluar" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Jam Keluar
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-sign-out-alt text-gray-400"></i>
                        </div>
                        <input type="time" 
                               id="jam_keluar" 
                               name="jam_keluar" 
                               value="{{ $absensi->jam_keluar }}"
                               class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('jam_keluar')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Keterangan
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 pt-3 pointer-events-none">
                        <i class="fas fa-sticky-note text-gray-400"></i>
                    </div>
                    <textarea id="keterangan" 
                              name="keterangan" 
                              rows="3"
                              maxlength="500"
                              class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Keterangan tambahan">{{ old('keterangan', $absensi->keterangan) }}</textarea>
                    <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span id="keterangan-count">{{ strlen(old('keterangan', $absensi->keterangan ?? '')) }}</span>/500 karakter
                    </div>
                </div>
                @error('keterangan')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-0.5 mr-3"></i>
                    <div>
                        <h4 class="text-sm font-medium text-blue-800 dark:text-blue-200">Tips Pengisian Absensi</h4>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <p>• Status "Hadir" tidak memerlukan keterangan</p>
                            <p>• Status "Izin", "Sakit", atau "Alpa" sebaiknya diisi keterangan</p>
                            <p>• Jam masuk dan keluar opsional, diisi jika ada</p>
                            <p>• Tanggal tidak bisa melebihi hari ini</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <a href="{{ route('absensi.show', $absensi) }}" 
                   class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-eye mr-2"></i>
                    Lihat Detail
                </a>
                <a href="{{ route('absensi.index') }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Update
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Character counter
function updateCharCount(textareaId, countId, maxLength) {
    const textarea = document.getElementById(textareaId);
    const countSpan = document.getElementById(countId);

    textarea.addEventListener('input', function() {
        const remaining = maxLength - this.value.length;
        countSpan.textContent = this.value.length;

        if (remaining < 50) {
            countSpan.classList.add('text-red-500');
        } else {
            countSpan.classList.remove('text-red-500');
        }
    });
}

// Toggle keterangan field based on status
function toggleKeterangan(status) {
    const keteranganField = document.getElementById('keterangan');

    if (status === 'hadir') {
        keteranganField.value = '';
        keteranganField.disabled = true;
        keteranganField.classList.add('bg-gray-100', 'dark:bg-gray-600');
    } else {
        keteranganField.disabled = false;
        keteranganField.classList.remove('bg-gray-100', 'dark:bg-gray-600');

        // Auto-fill keterangan based on status if empty
        if (!keteranganField.value) {
            if (status === 'izin') {
                keteranganField.value = 'Izin';
            } else if (status === 'sakit') {
                keteranganField.value = 'Sakit';
            } else if (status === 'alpa') {
                keteranganField.value = 'Tanpa keterangan';
            }
        }
    }

    // Update character count
    updateCharCount('keterangan', 'keterangan-count', 500);
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCharCount('keterangan', 'keterangan-count', 500);
    toggleKeterangan('{{ $absensi->status_kehadiran }}');
});
</script>
@endpush
@endsection
