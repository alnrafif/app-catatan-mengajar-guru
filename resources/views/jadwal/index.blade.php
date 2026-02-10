@extends('layouts.app')

@section('title', 'Data Jadwal Pelajaran')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Data Jadwal Pelajaran</h1>
            <p class="text-gray-600 dark:text-gray-400">Kelola jadwal pelajaran dan pengajaran</p>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('jadwal.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i>
                Tambah Jadwal
            </a>

            <a href="{{ route('jadwal.generate') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-magic mr-2"></i>
                Auto Generate
            </a>

            <form method="POST" action="{{ route('laporan.export', 'jadwal') }}" class="inline-flex">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari Jadwal</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Mata pelajaran, guru, ruangan...">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas</label>
                <select name="kelas_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kelas</option>
                    @foreach($kelas as $k)
                        <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Guru</label>
                <select name="guru_id" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $guru)
                        <option value="{{ $guru->id }}" {{ request('guru_id') == $guru->id ? 'selected' : '' }}>
                            {{ $guru->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Hari</label>
                <select name="hari" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Hari</option>
                    @foreach($hari as $h)
                        <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>
                            {{ ucfirst($h) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <div class="flex space-x-2 w-full">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-2 px-4 font-medium transition-colors duration-200">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <a href="{{ route('jadwal.index') }}" class="flex-1 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-white rounded-lg py-2 px-4 font-medium text-center transition-colors duration-200">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-blue-600 dark:text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700 dark:text-blue-300">Total Jadwal</p>
                    <p class="text-xl font-bold text-blue-800 dark:text-blue-200">{{ $jadwals->total() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-green-50 dark:bg-green-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-green-600 dark:text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 dark:text-green-300">Aktif</p>
                    <p class="text-xl font-bold text-green-800 dark:text-green-200">{{ $jadwals->where('status', 'aktif')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chalkboard-teacher text-purple-600 dark:text-purple-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-purple-700 dark:text-purple-300">Guru Mengajar</p>
                    <p class="text-xl font-bold text-purple-800 dark:text-purple-200">{{ $jadwals->pluck('guru_id')->unique()->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-door-open text-orange-600 dark:text-orange-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-orange-700 dark:text-orange-300">Ruangan Digunakan</p>
                    <p class="text-xl font-bold text-orange-800 dark:text-orange-200">{{ $jadwals->pluck('ruangan')->unique()->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-calendar mr-2"></i>
                                Hari & Waktu
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-book mr-2"></i>
                                Mata Pelajaran
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-school mr-2"></i>
                                Kelas
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user-tie mr-2"></i>
                                Guru
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-door-open mr-2"></i>
                                Ruangan
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-2"></i>
                                Durasi
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-info-circle mr-2"></i>
                                Status
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-cog mr-2"></i>
                                Aksi
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($jadwals as $jadwal)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                                    {{ ucfirst($jadwal->hari) }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">{{ $jadwal->mataPelajaran->nama_mapel ?? '-' }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $jadwal->semester }} {{ $jadwal->tahun_ajaran }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">{{ $jadwal->kelas->nama_kelas ?? '-' }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $jadwal->kelas->jurusan ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">{{ $jadwal->guru->nama ?? '-' }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $jadwal->guru->bidang_studi ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white font-medium">{{ $jadwal->ruangan }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                @php
                                    $jamMulai = \Carbon\Carbon::parse($jadwal->jam_mulai);
                                    $jamSelesai = \Carbon\Carbon::parse($jadwal->jam_selesai);
                                    $jamSekarang = \Carbon\Carbon::now();
                                    $jamHariIni = \Carbon\Carbon::now()->format('H:i');
                                    $hariIni = strtolower(\Carbon\Carbon::now()->format('l'));

                                    $isToday = $jadwal->hari === $hariIni;
                                    $isNow = $isToday && $jamSekarang >= $jamMulai->format('H:i') && $jamSekarang <= $jamSelesai->format('H:i');
                                    $isUpcoming = $isToday && $jamSekarang < $jamMulai->format('H:i');
                                @endphp

                                @if($isNow)
                                    <span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200 rounded-full text-xs font-semibold">
                                        <i class="fas fa-play-circle mr-1"></i>Sedang Berlangsung
                                    </span>
                                @elseif($isUpcoming)
                                    <span class="px-2 py-1 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200 rounded-full text-xs font-semibold">
                                        <i class="fas fa-clock mr-1"></i>Akan Dimulai
                                    </span>
                                @elseif($isToday && $jamSekarang > $jamSelesai->format('H:i'))
                                    <span class="px-2 py-1 bg-gray-100 dark:bg-gray-900/30 text-gray-800 dark:text-gray-200 rounded-full text-xs font-semibold">
                                        <i class="fas fa-check-circle mr-1"></i>Selesai
                                    </span>
                                @else
                                    <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                                        <i class="fas fa-calendar-day mr-1"></i>{{ ucfirst($jadwal->hari) }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white font-medium">
                                @php
                                    $durasi = \Carbon\Carbon::parse($jadwal->jam_mulai)->diffInMinutes(\Carbon\Carbon::parse($jadwal->jam_selesai));
                                @endphp
                                {{ $durasi }} menit
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'aktif' => 'green',
                                    'selesai' => 'blue',
                                    'batal' => 'red'
                                ];
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                bg-{{ $statusColors[$jadwal->status] }}-100 dark:bg-{{ $statusColors[$jadwal->status] }}-900/30 
                                text-{{ $statusColors[$jadwal->status] }}-800 dark:text-{{ $statusColors[$jadwal->status] }}-200">
                                <i class="fas fa-circle mr-1 text-{{ $statusColors[$jadwal->status] }}-500"></i>
                                {{ ucfirst($jadwal->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('jadwal.show', $jadwal) }}" 
                                   class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('jadwal.edit', $jadwal) }}" 
                                   class="text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="confirmDelete('{{ $jadwal->mataPelajaran->nama_mapel ?? 'Jadwal' }} - {{ $jadwal->kelas->nama_kelas ?? '' }}', this)"
                                            class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center">
                            <div class="text-gray-400 dark:text-gray-500">
                                <i class="fas fa-calendar-alt text-4xl mb-4"></i>
                                <p class="text-lg">Tidak ada data jadwal</p>
                                <p class="text-sm mt-2">Mulai dengan menambahkan jadwal pelajaran</p>
                                <a href="{{ route('jadwal.create') }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    <i class="fas fa-plus mr-2"></i>Tambah Jadwal
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jadwals->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $jadwals->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl p-6 max-w-md w-full mx-4">
        <div class="text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/30 mb-4">
                <i class="fas fa-exclamation-triangle text-red-600 dark:text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Konfirmasi Hapus</h3>
            <p class="text-gray-500 dark:text-gray-400 mb-6">
                Apakah Anda yakin ingin menghapus jadwal <span id="deleteName" class="font-semibold text-gray-700 dark:text-gray-300"></span>?
            </p>
            <div class="flex justify-center space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="px-5 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 rounded-lg font-medium hover:bg-gray-400 dark:hover:bg-gray-600 transition-colors">
                    Batal
                </button>
                <button type="button" onclick="submitDeleteForm()" class="px-5 py-2 bg-red-600 text-white rounded-lg font-medium hover:bg-red-700 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let deleteForm = null;

function confirmDelete(name, button) {
    deleteForm = button.closest('form');
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    deleteForm = null;
}

function submitDeleteForm() {
    if (deleteForm) {
        deleteForm.submit();
    }
}

// Auto-refresh filter functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.querySelector('form[method="GET"]');
    const searchInput = filterForm.querySelector('input[name="search"]');
    const kelasSelect = filterForm.querySelector('select[name="kelas_id"]');
    const guruSelect = filterForm.querySelector('select[name="guru_id"]');
    const hariSelect = filterForm.querySelector('select[name="hari"]');

    // Auto-submit on search input with debounce
    let searchTimeout;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                filterForm.submit();
            }, 500); // 500ms delay
        });
    }

    // Auto-submit on dropdown change
    if (kelasSelect) {
        kelasSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }

    if (guruSelect) {
        guruSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }

    if (hariSelect) {
        hariSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
});

// Close modal on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeDeleteModal();
    }
});

// Close modal on background click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>

<style>
/* Custom pagination styles */
.pagination {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
}

.page-item {
    margin: 0 2px;
}

.page-link {
    display: block;
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #e5e7eb;
    background-color: white;
    color: #374151;
    text-decoration: none;
    transition: all 0.2s;
}

.page-item.active .page-link {
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

.page-item.disabled .page-link {
    opacity: 0.5;
    cursor: not-allowed;
}

.page-link:hover:not(.disabled) {
    background-color: #f3f4f6;
}

.dark .page-link {
    background-color: #1f2937;
    border-color: #374151;
    color: #d1d5db;
}

.dark .page-item.active .page-link {
    background-color: #3b82f6;
    border-color: #3b82f6;
    color: white;
}

.dark .page-link:hover:not(.disabled) {
    background-color: #374151;
}
</style>
@endpush
@endsection
