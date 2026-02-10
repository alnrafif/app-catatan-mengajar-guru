@extends('layouts.app')

@section('title')
    Kegiatan {{ $guru->name }} - Admin
@endsection

@section('header')
    <div class="flex justify-between items-center">
        <div class="flex items-center">
            <a href="{{ route('admin.kegiatan.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white mr-3">
                <i class="fas fa-arrow-left"></i>
            </a>
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Kegiatan {{ $guru->name }}</h1>
        </div>
        <a href="{{ route('admin.kegiatan.create') }}?guru_id={{ $guru->id }}" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
            <i class="fas fa-plus mr-2"></i>Tambah Kegiatan
        </a>
    </div>
@endsection

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 mb-6">
            <div class="flex items-center">
                @if($guru->guru && $guru->guru->foto)
                    <img src="{{ asset('storage/' . $guru->guru->foto) }}" 
                         alt="Avatar {{ $guru->name }}" 
                         class="h-16 w-16 rounded-full object-cover mr-4"
                         onerror="this.src='{{ asset('images/default-avatar.png') }}'">
                @else
                    <div class="h-16 w-16 rounded-full bg-green-500 flex items-center justify-center mr-4">
                        <span class="text-white text-xl font-medium">{{ substr($guru->name, 0, 1) }}</span>
                    </div>
                @endif
                <div class="flex-1">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $guru->name }}</h2>
                    <p class="text-gray-600 dark:text-gray-400">{{ $guru->email }}</p>
                    <div class="flex items-center mt-2">
                        <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 rounded-full text-sm font-medium mr-2">
                            <i class="fas fa-book mr-1"></i>{{ $kegiatans->count() }} Kegiatan
                        </span>
                        <span class="px-3 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 rounded-full text-sm font-medium">
                            <i class="fas fa-calendar-check mr-1"></i>{{ $kegiatans->where('tanggal', '>=', now()->format('Y-m-d'))->count() }} Akan Datang
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-filter text-blue-600 dark:text-blue-400 mr-2"></i>Filter Kegiatan
            </h2>

            <form method="GET" action="{{ route('admin.kegiatan.guru', $guru->id) }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
                           class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kelas</label>
                    <select name="kelas_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas ?? [] as $kls)
                            <option value="{{ $kls->id }}" {{ request('kelas_id') == $kls->id ? 'selected' : '' }}>
                                {{ $kls->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Mata Pelajaran</label>
                    <select name="mapel_id" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:focus:ring-blue-400 dark:focus:border-blue-400">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach($mapels ?? [] as $mapel)
                            <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-3 flex gap-2 mt-4">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.kegiatan.guru', $guru->id) }}" class="bg-gray-500 hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-500 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                        <i class="fas fa-times mr-2"></i>Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white dark:bg-gray-800 shadow-xl rounded-xl overflow-hidden">

            <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 dark:from-blue-900/20 dark:to-indigo-900/20 border-b border-blue-200 dark:border-blue-800">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
                        <i class="fas fa-book text-blue-600 dark:text-blue-400 mr-2"></i>
                        Daftar Kegiatan
                    </h2>
                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 rounded-full text-sm font-medium">
                        {{ $kegiatans->count() }} Kegiatan
                    </span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kelas</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Mapel</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Materi Ajar</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse($kegiatans as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <span class="px-2 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300 rounded-full text-xs font-medium">
                                        #{{ $item->id }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    <div class="flex items-center">
                                        <i class="fas fa-calendar text-blue-500 dark:text-blue-400 mr-2"></i>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @if($item->kelas)
                                        <span class="px-2 py-1 bg-purple-100 dark:bg-purple-900/40 text-purple-800 dark:text-purple-300 rounded-full text-xs font-medium">
                                            {{ $item->kelas->nama_kelas }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-600">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @if($item->mataPelajaran)
                                        <span class="px-2 py-1 bg-orange-100 dark:bg-orange-900/40 text-orange-800 dark:text-orange-300 rounded-full text-xs font-medium">
                                            {{ $item->mataPelajaran->nama_mapel }}
                                        </span>
                                    @else
                                        <span class="text-gray-400 dark:text-gray-600">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    <div class="max-w-xs">
                                        <p class="truncate" title="{{ $item->topik }}">
                                            {{ \Illuminate\Support\Str::limit($item->topik, 50) }}
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    @if($item->tanggal >= now()->format('Y-m-d'))
                                        <span class="px-2 py-1 bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300 rounded-full text-xs font-medium">
                                            <i class="fas fa-clock mr-1"></i>Akan Datang
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 rounded-full text-xs font-medium">
                                            <i class="fas fa-check mr-1"></i>Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.kegiatan.show', $item->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 inline-flex items-center px-3 py-1 rounded-md border border-indigo-300 dark:border-indigo-600 hover:border-indigo-400 dark:hover:border-indigo-500 transition-colors duration-200"
                                           title="Lihat Detail">
                                            <i class="fas fa-eye mr-1"></i>
                                            Detail
                                        </a>
                                        <a href="{{ route('admin.kegiatan.edit', $item->id) }}" 
                                           class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 inline-flex items-center px-3 py-1 rounded-md border border-blue-300 dark:border-blue-600 hover:border-blue-400 dark:hover:border-blue-500 transition-colors duration-200"
                                           title="Edit Kegiatan">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.kegiatan.destroy', $item->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 inline-flex items-center px-3 py-1 rounded-md border border-red-300 dark:border-red-600 hover:border-red-400 dark:hover:border-red-500 transition-colors duration-200"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')"
                                                    title="Hapus Kegiatan">
                                                <i class="fas fa-trash mr-1"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-book text-gray-400 dark:text-gray-600 text-4xl mb-4"></i>
                                        <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Belum ada kegiatan</h3>
                                        <p class="text-gray-500 dark:text-gray-400 mb-4">{{ $guru->name }} belum memiliki kegiatan yang dicatat.</p>
                                        <a href="{{ route('admin.kegiatan.create') }}?guru_id={{ $guru->id }}" 
                                           class="bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Kegiatan Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($kegiatans->hasPages())
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700 dark:text-gray-300">
                            Menampilkan {{ $kegiatans->firstItem() }} sampai {{ $kegiatans->lastItem() }} dari {{ $kegiatans->total() }} data
                        </div>
                        <div class="flex space-x-2">
                            @if($kegiatans->onFirstPage())
                                <span class="px-3 py-1 text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 rounded-md text-sm font-medium">Previous</span>
                            @else
                                <a href="{{ $kegiatans->previousPageUrl() }}" 
                                   class="px-3 py-1 text-white bg-blue-600 dark:bg-blue-700 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-200">
                                    Previous
                                </a>
                            @endif

                            @if($kegiatans->hasMorePages())
                                <a href="{{ $kegiatans->nextPageUrl() }}" 
                                   class="px-3 py-1 text-white bg-blue-600 dark:bg-blue-700 rounded-md text-sm font-medium hover:bg-blue-700 dark:hover:bg-blue-600 transition-colors duration-200">
                                    Next
                                </a>
                            @else
                                <span class="px-3 py-1 text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700 rounded-md text-sm font-medium">Next</span>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
