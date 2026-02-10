@extends('layouts.app')

@section('title', 'History Pengguna')

@section('content')
<div class="space-y-6">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Riwayat Aktivitas</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Pantau semua aktivitas pengguna di sistem</p>
        </div>
        
        <div class="flex space-x-2 mt-4 md:mt-0">
            <form method="POST" action="{{ route('laporan.export', 'history') }}" class="inline-flex">
                @csrf
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-file-pdf mr-2"></i>
                    PDF
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Aktivitas</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-day text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Hari Ini</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['today'] }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-week text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Minggu Ini</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['this_week'] }}</h3>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center">
                    <i class="fas fa-list text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tipe Data</p>
                    <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $stats['by_subject']->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Data</label>
                <select name="subject_type" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="">Semua</option>
                    <option value="User" {{ request('subject_type') === 'User' ? 'selected' : '' }}>Pengguna</option>
                    <option value="Guru" {{ request('subject_type') === 'Guru' ? 'selected' : '' }}>Guru</option>
                    <option value="Siswa" {{ request('subject_type') === 'Siswa' ? 'selected' : '' }}>Siswa</option>
                    <option value="Kelas" {{ request('subject_type') === 'Kelas' ? 'selected' : '' }}>Kelas</option>
                    <option value="Jadwal" {{ request('subject_type') === 'Jadwal' ? 'selected' : '' }}>Jadwal</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aksi</label>
                <select name="action" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
                    <option value="">Semua</option>
                    <option value="create" {{ request('action') === 'create' ? 'selected' : '' }}>Membuat</option>
                    <option value="update" {{ request('action') === 'update' ? 'selected' : '' }}>Memperbarui</option>
                    <option value="delete" {{ request('action') === 'delete' ? 'selected' : '' }}>Menghapus</option>
                    <option value="import" {{ request('action') === 'import' ? 'selected' : '' }}>Mengimpor</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai</label>
                <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg dark:bg-gray-700 dark:text-white">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full text-white font-medium py-2 rounded-lg transition-colors" style="background-color: #2563eb !important;">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
            </div>
        </form>
    </div>

    <div class="space-y-3">
        @forelse($activities as $aktivitas)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 p-4 border-l-4 border-{{ $aktivitas->getColor() }}-500">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-4 flex-1">
                    <div class="w-10 h-10 bg-{{ $aktivitas->getColor() }}-100 dark:bg-{{ $aktivitas->getColor() }}-900/30 rounded-lg flex items-center justify-center flex-shrink-0 mt-1">
                        <i class="fas {{ $aktivitas->getIcon() }} text-{{ $aktivitas->getColor() }}-600 dark:text-{{ $aktivitas->getColor() }}-400"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-semibold text-gray-800 dark:text-white">{{ $aktivitas->user->name }}</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ \App\Models\AktivitasLog::getActionLabel($aktivitas->action) }}</span>
                            <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $aktivitas->getSubjectLabel() }}</span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $aktivitas->description }}</p>
                        <div class="flex items-center gap-2 mt-2 text-xs text-gray-500 dark:text-gray-400">
                            <i class="fas fa-clock"></i>
                            <span>{{ $aktivitas->created_at->diffForHumans() }}</span>
                            <span class="text-gray-400">|</span>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $aktivitas->ip_address }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('aktivitas.show', $aktivitas) }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-sm font-medium ml-4 flex-shrink-0">
                    Detail →
                </a>
            </div>
        </div>
        @empty
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 text-center">
            <i class="fas fa-inbox text-4xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <p class="text-gray-500 dark:text-gray-400">Tidak ada aktivitas ditemukan</p>
        </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $activities->links() }}
    </div>
</div>
@endsection
