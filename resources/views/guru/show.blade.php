@extends('layouts.app')

@section('title', 'Detail Guru')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Data Guru</h1>
                <p class="text-gray-600 dark:text-gray-400">Informasi lengkap guru</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('guru.edit', $guru) }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('guru.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden mb-6">
        @if($guru->user && $guru->user->banner)
            <div class="h-32 bg-cover bg-center bg-no-repeat" style="background-image: url('{{ asset('storage/' . $guru->user->banner) }}')"></div>
        @else
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 h-32"></div>
        @endif
        
        <div class="px-6 pb-6 -mt-16">
            
            <div class="flex flex-col md:flex-row items-start md:items-center">
                
                <div class="relative mb-4 md:mb-0 md:mr-6">
                    @if($guru->foto)
                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" 
                             class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover">
                    @else
                        <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-4xl font-bold">{{ substr($guru->nama, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <div class="absolute bottom-2 right-2">
                        @php
                            $statusColors = [
                                'aktif' => 'bg-green-500',
                                'non-aktif' => 'bg-red-500',
                                'cuti' => 'bg-yellow-500'
                            ];
                        @endphp
                        <div class="w-6 h-6 {{ $statusColors[$guru->status] }} rounded-full border-2 border-white"></div>
                    </div>
                </div>

                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $guru->nama }}</h2>
                            <p class="text-gray-600 dark:text-gray-400">
                                <i class="fas fa-id-card mr-1"></i>NIP: {{ $guru->nip }}
                            </p>
                            <div class="flex items-center mt-2 space-x-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    @if($guru->status == 'aktif') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                    @elseif($guru->status == 'cuti') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                                    @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                                    <i class="fas fa-circle mr-1 text-xs"></i>
                                    {{ ucfirst($guru->status) }}
                                </span>
                                <span class="text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-book mr-1"></i>{{ $guru->bidang_studi }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 md:mt-0 text-right">
                            <p class="text-gray-600 dark:text-gray-400">Bergabung</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($guru->tanggal_bergabung)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-user mr-2"></i>
                Informasi Pribadi
            </h3>
            
            <div class="space-y-4">
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Jenis Kelamin</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ $guru->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Tanggal Lahir</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ \Carbon\Carbon::parse($guru->tanggal_lahir)->translatedFormat('d F Y') }}
                        <span class="text-gray-500 dark:text-gray-400 ml-2">
                            ({{ \Carbon\Carbon::parse($guru->tanggal_lahir)->age }} tahun)
                        </span>
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Gelar Akademik</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ $guru->gelar ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-address-book mr-2"></i>
                Kontak
            </h3>
            
            <div class="space-y-4">
                <div class="flex items-center">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Telepon</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-phone-alt mr-2 text-blue-500"></i>
                        {{ $guru->telepon }}
                    </div>
                </div>
                
                <div class="flex items-center">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Email</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-envelope mr-2 text-blue-500"></i>
                        {{ $guru->email }}
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Alamat</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                        {{ $guru->alamat }}
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-briefcase mr-2"></i>
                Informasi Profesional
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Bidang Studi</h4>
                    <p class="text-lg font-semibold text-gray-800 dark:text-white">
                        <i class="fas fa-book text-blue-500 mr-2"></i>
                        {{ $guru->bidang_studi }}
                    </p>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Status</h4>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                        @if($guru->status == 'aktif') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                        @elseif($guru->status == 'cuti') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                        @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                        <i class="fas fa-circle mr-1 text-xs"></i>
                        {{ ucfirst($guru->status) }}
                    </span>
                </div>
                
                <div>
                    <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Masa Kerja</h4>
                    <p class="text-lg font-semibold text-gray-800 dark:text-white">
                        {{ \Carbon\Carbon::parse($guru->tanggal_bergabung)->diffInYears() }} tahun
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i>
                Data diperbarui: {{ $guru->updated_at->diffForHumans() }}
            </p>
        </div>
        
        <div class="flex space-x-2">
            <form action="{{ route('guru.destroy', $guru) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="confirmDelete('{{ $guru->nama }}', this)"
                        class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>Hapus
                </button>
            </form>
        </div>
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
                Apakah Anda yakin ingin menghapus data guru <span id="deleteName" class="font-semibold text-gray-700 dark:text-gray-300"></span>?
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
@endpush
@endsection