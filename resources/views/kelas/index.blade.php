@extends('layouts.app')

@section('title', 'Data Kelas')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Data Kelas</h1>
            <p class="text-gray-600 dark:text-gray-400">Kelola data kelas dan jurusan</p>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('kelas.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-plus mr-2"></i>
                Tambah Kelas
            </a>

            <form method="POST" action="{{ route('laporan.export', 'kelas') }}" class="inline-flex">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Cari Kelas</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           class="pl-10 w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Nama atau kode kelas...">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tingkat</label>
                <select name="tingkat" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Tingkat</option>
                    <option value="X" {{ request('tingkat') == 'X' ? 'selected' : '' }}>X (Sepuluh)</option>
                    <option value="XI" {{ request('tingkat') == 'XI' ? 'selected' : '' }}>XI (Sebelas)</option>
                    <option value="XII" {{ request('tingkat') == 'XII' ? 'selected' : '' }}>XII (Dua Belas)</option>
                </select>
            </div>

<div>
    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jurusan</label>
    <select name="jurusan" class="w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-800 dark:text-white py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        <option value="">Semua Jurusan</option>
        @php
            // Mengambil jurusan langsung dari database jika $kelas adalah query builder
            $jurusanList = App\Models\Kelas::select('jurusan')
                ->distinct()
                ->whereNotNull('jurusan')
                ->where('jurusan', '!=', '')
                ->orderBy('jurusan')
                ->pluck('jurusan');
        @endphp

        @foreach($jurusanList as $jurusan)
            <option value="{{ $jurusan }}" {{ request('jurusan') == $jurusan ? 'selected' : '' }}>
                {{ $jurusan }}
            </option>
        @endforeach
    </select>
</div>

            <div class="flex items-end">
                <div class="flex space-x-2 w-full">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-2 px-4 font-medium transition-colors duration-200">
                        <i class="fas fa-filter mr-2"></i>Filter
                    </button>
                    <a href="{{ route('kelas.index') }}" class="flex-1 bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-white rounded-lg py-2 px-4 font-medium text-center transition-colors duration-200">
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
                    <i class="fas fa-school text-blue-600 dark:text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700 dark:text-blue-300">Total Kelas</p>
                    <p class="text-xl font-bold text-blue-800 dark:text-blue-200">{{ $kelas->total() }}</p>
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
                    <p class="text-xl font-bold text-green-800 dark:text-green-200">{{ $kelas->where('status', 'aktif')->count() }}</p>
                </div>
            </div>
        </div>

        <div class="bg-purple-50 dark:bg-purple-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-purple-600 dark:text-purple-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-purple-700 dark:text-purple-300">Total Siswa</p>
                    <p class="text-xl font-bold text-purple-800 dark:text-purple-200">{{ $kelas->sum('jumlah_siswa_realtime') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-orange-50 dark:bg-orange-900/20 rounded-xl p-4">
            <div class="flex items-center">
                <div class="w-10 h-10 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-pie text-orange-600 dark:text-orange-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-orange-700 dark:text-orange-300">Kapasitas</p>
                    <p class="text-xl font-bold text-orange-800 dark:text-orange-200">{{ $kelas->sum('kapasitas') }}</p>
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
                                <i class="fas fa-hashtag mr-2"></i>
                                Kode & Nama
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-layer-group mr-2"></i>
                                Tingkat & Jurusan
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-user-tie mr-2"></i>
                                Wali Kelas
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-2"></i>
                                Kapasitas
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
                    @forelse($kelas as $kelasItem)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                        {{ $kelasItem->tingkat }}
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ $kelasItem->nama_kelas }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                        Kode: {{ $kelasItem->kode_kelas }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900 dark:text-white">
                                <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/30 text-blue-800 dark:text-blue-200 rounded-full text-xs font-semibold">
                                    {{ $kelasItem->tingkat }}
                                </span>
                            </div>
                            <div class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                {{ $kelasItem->jurusan }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($kelasItem->guru)
                                <div class="text-sm text-gray-900 dark:text-white">{{ $kelasItem->guru->nama }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $kelasItem->guru->nip }}</div>
                            @else
                                <div class="text-sm text-gray-400 dark:text-gray-500 italic">Belum ada wali kelas</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-1">
                                    <div class="text-sm text-gray-900 dark:text-white">
                                        {{ $kelasItem->jumlah_siswa_realtime }} / {{ $kelasItem->kapasitas }}
                                    </div>
                                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mt-1">
                                        @php
                                            $percentage = $kelasItem->kapasitas > 0 ? ($kelasItem->jumlah_siswa_realtime / $kelasItem->kapasitas) * 100 : 0;
                                        @endphp
                                        <div class="bg-{{ $percentage >= 90 ? 'red' : ($percentage >= 70 ? 'yellow' : 'green') }}-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'aktif' => 'green',
                                    'non-aktif' => 'red'
                                ];
                            @endphp
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                bg-{{ $statusColors[$kelasItem->status] }}-100 dark:bg-{{ $statusColors[$kelasItem->status] }}-900/30 
                                text-{{ $statusColors[$kelasItem->status] }}-800 dark:text-{{ $statusColors[$kelasItem->status] }}-200">
                                <i class="fas fa-circle mr-1 text-{{ $statusColors[$kelasItem->status] }}-500"></i>
                                {{ ucfirst($kelasItem->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('kelas.show', $kelasItem) }}" 
                                   class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300"
                                   title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('kelas.edit', $kelasItem) }}" 
                                   class="text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300"
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('kelas.destroy', $kelasItem) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            onclick="confirmDelete('{{ $kelasItem->nama_kelas }}', this)"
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
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="text-gray-400 dark:text-gray-500">
                                <i class="fas fa-school text-4xl mb-4"></i>
                                <p class="text-lg">Tidak ada data kelas</p>
                                <p class="text-sm mt-2">Mulai dengan menambahkan kelas baru</p>
                                <a href="{{ route('kelas.create') }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                    <i class="fas fa-plus mr-2"></i>Tambah Kelas
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kelas->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
            {{ $kelas->links() }}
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
                Apakah Anda yakin ingin menghapus data kelas <span id="deleteName" class="font-semibold text-gray-700 dark:text-gray-300"></span>?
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
