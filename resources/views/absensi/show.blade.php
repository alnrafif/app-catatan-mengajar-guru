@extends('layouts.app')

@section('title', 'Detail Absensi Siswa')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Absensi Siswa</h1>
            <p class="text-gray-600 dark:text-gray-400">Informasi lengkap kehadiran siswa</p>
        </div>

        <div class="flex space-x-2">
            <a href="{{ route('absensi.edit', $absensi) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-print mr-2"></i>
                Cetak
            </button>
            <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Siswa</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                        @if($absensi->siswa->foto)
                            <img src="{{ asset('storage/' . $absensi->siswa->foto) }}" alt="{{ $absensi->siswa->nama }}" class="w-16 h-16 rounded-full object-cover">
                        @else
                            <i class="fas fa-user-graduate text-blue-600 dark:text-blue-400 text-2xl"></i>
                        @endif
                    </div>
                    <div class="flex-1">
                        <h4 class="text-xl font-semibold text-gray-800 dark:text-white">{{ $absensi->siswa->nama }}</h4>
                        <p class="text-gray-600 dark:text-gray-400">NIS: {{ $absensi->siswa->nis }}</p>
                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500 dark:text-gray-400">
                            <span><i class="fas fa-venus-mars mr-1"></i>{{ $absensi->siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            <span><i class="fas fa-phone mr-1"></i>{{ $absensi->siswa->telepon }}</span>
                            <span><i class="fas fa-envelope mr-1"></i>{{ $absensi->siswa->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Kelas</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Nama Kelas</label>
                        <div class="text-gray-800 dark:text-white font-medium">
                            {{ $absensi->kelas->nama_kelas }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Kode Kelas</label>
                        <div class="text-gray-800 dark:text-white">
                            {{ $absensi->kelas->kode_kelas }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Wali Kelas</label>
                        <div class="text-gray-800 dark:text-white">
                            {{ $absensi->kelas->waliKelas->nama ?? '-' }}
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Kapasitas</label>
                        <div class="text-gray-800 dark:text-white">
                            {{ $absensi->kelas->siswas->count() }} / {{ $absensi->kelas->kapasitas }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Detail Absensi</h3>

                <div class="space-y-4">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Tanggal</label>
                            <div class="text-gray-800 dark:text-white font-medium">
                                {{ \Carbon\Carbon::parse($absensi->tanggal)->format('l, d F Y') }}
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Hari</label>
                            <div class="text-gray-800 dark:text-white">
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                                    {{ ucfirst($absensi->hari) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Status Kehadiran</label>
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-{{ $absensi->status_color }}-100 dark:bg-{{ $absensi->status_color }}-900/30 rounded-full flex items-center justify-center">
                                <i class="fas fa-{{ $absensi->status_icon }} text-{{ $absensi->status_color }}-600 dark:text-{{ $absensi->status_color }}-400 text-xl"></i>
                            </div>
                            <div>
                                <div class="text-lg font-semibold text-gray-800 dark:text-white">
                                    {{ ucfirst($absensi->status_kehadiran) }}
                                </div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    Status kehadiran pada hari ini
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($absensi->keterangan)
                    <div>
                        <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Keterangan</label>
                        <div class="text-gray-800 dark:text-white bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
                            {{ $absensi->keterangan }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Jam Kehadiran</h3>

                <div class="space-y-3">
                    @if($absensi->jam_masuk)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Jam Masuk</span>
                        <span class="text-gray-800 dark:text-white font-medium">
                            <i class="fas fa-sign-in-alt mr-1"></i>{{ $absensi->jam_masuk }}
                        </span>
                    </div>
                    @endif

                    @if($absensi->jam_keluar)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Jam Keluar</span>
                        <span class="text-gray-800 dark:text-white font-medium">
                            <i class="fas fa-sign-out-alt mr-1"></i>{{ $absensi->jam_keluar }}
                        </span>
                    </div>
                    @endif

                    @if($absensi->jam_masuk && $absensi->jam_keluar)
                    <div class="pt-3 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Total Waktu</span>
                            <span class="text-gray-800 dark:text-white font-medium">
                                {{ floor($absensi->durasi / 60) }} jam {{ $absensi->durasi % 60 }} menit
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            @if($absensi->guru)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Guru</h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Nama Guru</span>
                        <span class="text-gray-800 dark:text-white font-medium">
                            {{ $absensi->guru->nama }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">NIP</span>
                        <span class="text-gray-800 dark:text-white">
                            {{ $absensi->guru->nip }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Bidang Studi</span>
                        <span class="text-gray-800 dark:text-white">
                            {{ $absensi->guru->bidang_studi }}
                        </span>
                    </div>
                </div>
            </div>
            @endif

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Sistem</h3>

                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Dibuat</span>
                        <span class="text-gray-800 dark:text-white text-sm">
                            {{ $absensi->created_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">Diupdate</span>
                        <span class="text-gray-800 dark:text-white text-sm">
                            {{ $absensi->updated_at->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600 dark:text-gray-400">ID Absensi</span>
                        <span class="text-gray-800 dark:text-white text-sm font-mono">
                            #{{ $absensi->id }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Aksi</h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('absensi.edit', $absensi) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Absensi
            </a>

            <button onclick="window.print()" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-print mr-2"></i>
                Cetak
            </button>

            <a href="{{ route('absensi.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-list mr-2"></i>
                Daftar Absensi
            </a>

            <form action="{{ route('absensi.destroy', $absensi) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="if(confirm('Apakah Anda yakin ingin menghapus absensi ini?')) this.form.submit()"
                        class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>
                    Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Print function
window.addEventListener('beforeprint', function() {
    // Hide elements that shouldn't be printed
    document.querySelectorAll('button, form, a[href*="edit"], a[href*="destroy"]').forEach(el => {
        el.style.display = 'none';
    });
});

window.addEventListener('afterprint', function() {
    // Show elements again
    document.querySelectorAll('button, form, a[href*="edit"], a[href*="destroy"]').forEach(el => {
        el.style.display = '';
    });
});
</script>
@endpush
@endsection
