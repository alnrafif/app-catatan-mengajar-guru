@extends('layouts.app')

@section('title')
Kegiatan Mengajar
@endsection

@section('header')
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-semibold text-gray-900">Kegiatan Mengajar</h1>
        <a href="{{ route('kegiatan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
            <i class="fas fa-plus mr-2"></i>Tambah Kegiatan
        </a>
    </div>
@endsection

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-md p-4 mb-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-check-circle text-green-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-xl overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-blue-200">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900 flex items-center">
                            <i class="fas fa-book text-blue-600 mr-2"></i>
                            Daftar Kegiatan Mengajar
                        </h2>
                        <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                            {{ $kegiatans->count() }} Kegiatan
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guru</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Materi Ajar</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($kegiatans as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center mr-3">
                                            <span class="text-white text-xs font-medium">{{ substr($item->user->name, 0, 1) }}</span>
                                        </div>
                                        <div class="text-sm font-medium text-gray-900">{{ $item->user->name }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($item->topik, 50) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('kegiatan.show', $item->id) }}" 
                                           class="text-indigo-600 hover:text-indigo-900 inline-flex items-center px-3 py-1 rounded-md border border-indigo-300 hover:border-indigo-400 transition-colors duration-200">
                                            <i class="fas fa-eye mr-1"></i>
                                            Detail
                                        </a>
                                        <a href="{{ route('kegiatan.edit', $item->id) }}" 
                                           class="text-blue-600 hover:text-blue-900 inline-flex items-center px-3 py-1 rounded-md border border-blue-300 hover:border-blue-400 transition-colors duration-200">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('kegiatan.destroy', $item->id) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 inline-flex items-center px-3 py-1 rounded-md border border-red-300 hover:border-red-400 transition-colors duration-200"
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')">
                                                <i class="fas fa-trash mr-1"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center">
                                        <i class="fas fa-book text-gray-400 text-4xl mb-4"></i>
                                        <p class="text-gray-500 text-lg">Belum ada kegiatan mengajar</p>
                                        <p class="text-gray-400 text-sm mt-2">Mulai dengan menambah kegiatan pertama Anda</p>
                                        <a href="{{ route('kegiatan.create') }}" 
                                           class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition-colors duration-200">
                                            <i class="fas fa-plus mr-2"></i>
                                            Tambah Kegiatan
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="bg-white px-6 py-4 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        @if($kegiatans->hasPages())
                            <div class="text-sm text-gray-700">
                                Menampilkan {{ $kegiatans->firstItem() }} hingga {{ $kegiatans->lastItem() }} dari {{ $kegiatans->total() }} data
                            </div>
                            {{ $kegiatans->links() }}
                        @else
                            <div class="text-sm text-gray-700">
                                Total {{ $kegiatans->count() }} data kegiatan
                            </div>
                        @endif
                        <a href="{{ route('kegiatan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-150 ease-in-out">
                            <i class="fas fa-plus mr-2"></i>Tambah Kegiatan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
