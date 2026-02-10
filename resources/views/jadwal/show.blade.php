@extends('layouts.app')

@section('title', 'Detail Jadwal Pelajaran')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Jadwal Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-400">Informasi lengkap jadwal {{ $jadwal->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</p>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('jadwal.edit', $jadwal) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('jadwal.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Dasar</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Hari</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                            {{ ucfirst($jadwal->hari) }}
                        </span>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Waktu</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Durasi</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->diffInHours(\Carbon\Carbon::parse($jadwal->jam_selesai)) }} jam
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Mata Pelajaran</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama Mapel</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Semester</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ ucfirst($jadwal->semester) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tahun Ajaran</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->tahun_ajaran }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-school text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Kelas</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama Kelas</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Jurusan</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->jurusan ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tingkat</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->tingkat ?? '-' }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tie text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Guru & Ruangan</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Guru Pengajar</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->nama ?? '-' }}</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $jadwal->guru->bidang_studi ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Ruangan</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $jadwal->ruangan }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    @php
                        $statusColors = [
                            'aktif' => 'green',
                            'selesai' => 'blue',
                            'batal' => 'red'
                        ];
                    @endphp
                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        bg-{{ $statusColors[$jadwal->status] }}-100 dark:bg-{{ $statusColors[$jadwal->status] }}-900/30 
                        text-{{ $statusColors[$jadwal->status] }}-800 dark:text-{{ $statusColors[$jadwal->status] }}-200">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Informasi Tambahan</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h4 class="font-medium text-gray-800 dark:text-white mb-3">
                    <i class="fas fa-user-tie mr-2"></i>Informasi Guru
                </h4>
                @if($jadwal->guru)
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Nama Lengkap:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->nama }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">NIP:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->nip }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Bidang Studi:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->bidang_studi }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Telepon:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->telepon }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Email:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->guru->email }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Data guru tidak tersedia</p>
                @endif
            </div>

            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h4 class="font-medium text-gray-800 dark:text-white mb-3">
                    <i class="fas fa-school mr-2"></i>Informasi Kelas
                </h4>
                @if($jadwal->kelas)
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Nama Kelas:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->nama_kelas }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Tingkat:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->tingkat }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Jurusan:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->jurusan }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Kapasitas:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->kapasitas }} siswa</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 dark:text-gray-400">Jumlah Siswa:</span>
                            <span class="font-medium text-gray-800 dark:text-white">{{ $jadwal->kelas->jumlah_siswa }} siswa</span>
                        </div>
                    </div>
                @else
                    <p class="text-gray-500 dark:text-gray-400 italic">Data kelas tidak tersedia</p>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Aksi</h3>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <a href="{{ route('jadwal.edit', $jadwal) }}" class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit Jadwal
            </a>

            <button onclick="window.print()" class="inline-flex items-center justify-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-print mr-2"></i>
                Cetak
            </button>

            <a href="{{ route('jadwal.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-list mr-2"></i>
                Daftar Jadwal
            </a>

            <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="if(confirm('Apakah Anda yakin ingin menghapus jadwal {{ $jadwal->mataPelajaran->nama_mapel ?? 'ini' }}?')) this.form.submit()"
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
