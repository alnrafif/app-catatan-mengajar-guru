@extends('layouts.app')

@section('title', 'Detail Siswa')

@section('content')
<div class="max-w-4xl mx-auto">
    
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Data Siswa</h1>
                <p class="text-gray-600 dark:text-gray-400">Informasi lengkap siswa</p>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('siswa.edit', $siswa) }}" 
                   class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit
                </a>
                <a href="{{ route('siswa.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 h-32"></div>
        
        <div class="px-6 pb-6 -mt-16">
            
            <div class="flex flex-col md:flex-row items-start md:items-center">
                
                <div class="relative mb-4 md:mb-0 md:mr-6">
                    @if($siswa->foto)
                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama }}" 
                             class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover">
                    @else
                        <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 bg-gradient-to-r from-green-500 to-emerald-600 flex items-center justify-center">
                            <span class="text-white text-4xl font-bold">{{ substr($siswa->nama, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <div class="absolute bottom-2 right-2">
                        @php
                            $statusColors = [
                                'aktif' => 'bg-green-500',
                                'alumni' => 'bg-purple-500',
                                'pindah' => 'bg-yellow-500',
                                'keluar' => 'bg-red-500'
                            ];
                        @endphp
                        <div class="w-6 h-6 {{ $statusColors[$siswa->status] }} rounded-full border-2 border-white"></div>
                    </div>
                </div>

                <div class="flex-1">
                    <div class="flex flex-col md:flex-row md:items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $siswa->nama }}</h2>
                            <p class="text-gray-600 dark:text-gray-400">
                                <i class="fas fa-id-card mr-1"></i>NIS: {{ $siswa->nis }} | NISN: {{ $siswa->nisn }}
                            </p>
                            <div class="flex items-center mt-2 space-x-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    @if($siswa->status == 'aktif') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                    @elseif($siswa->status == 'alumni') bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200
                                    @elseif($siswa->status == 'pindah') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                                    @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                                    <i class="fas fa-circle mr-1 text-xs"></i>
                                    {{ ucfirst($siswa->status) }}
                                </span>
                                <span class="text-gray-600 dark:text-gray-400">
                                    <i class="fas fa-school mr-1"></i>
                                    @if($siswa->kelas)
                                        {{ $siswa->kelas->nama_kelas }}
                                    @else
                                        Belum ada kelas
                                    @endif
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 md:mt-0 text-right">
                            <p class="text-gray-600 dark:text-gray-400">Usia</p>
                            <p class="text-lg font-semibold text-gray-800 dark:text-white">
                                {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->age }} tahun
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
                        {{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Tempat/Tanggal Lahir</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ $siswa->tempat_lahir }}, 
                        {{ \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') }}
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Agama</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ ucfirst($siswa->agama) }}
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
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Alamat</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-map-marker-alt mr-2 text-blue-500"></i>
                        {{ $siswa->alamat }}
                    </div>
                </div>
                
                @if($siswa->telepon)
                <div class="flex items-center">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Telepon Siswa</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-phone-alt mr-2 text-blue-500"></i>
                        {{ $siswa->telepon }}
                    </div>
                </div>
                @endif
                
                @if($siswa->email)
                <div class="flex items-center">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Email</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        <i class="fas fa-envelope mr-2 text-blue-500"></i>
                        {{ $siswa->email }}
                    </div>
                </div>
                @endif
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-users mr-2"></i>
                Data Orang Tua
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-700 dark:text-blue-300 mb-3">Ayah</h4>
                    <div class="space-y-2">
                        <div class="flex">
                            <div class="w-1/3 text-blue-600 dark:text-blue-400">Nama</div>
                            <div class="w-2/3 font-medium text-gray-800 dark:text-white">{{ $siswa->nama_ayah }}</div>
                        </div>
                        @if($siswa->pekerjaan_ayah)
                        <div class="flex">
                            <div class="w-1/3 text-blue-600 dark:text-blue-400">Pekerjaan</div>
                            <div class="w-2/3 text-gray-700 dark:text-gray-300">{{ $siswa->pekerjaan_ayah }}</div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="bg-pink-50 dark:bg-pink-900/20 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-pink-700 dark:text-pink-300 mb-3">Ibu</h4>
                    <div class="space-y-2">
                        <div class="flex">
                            <div class="w-1/3 text-pink-600 dark:text-pink-400">Nama</div>
                            <div class="w-2/3 font-medium text-gray-800 dark:text-white">{{ $siswa->nama_ibu }}</div>
                        </div>
                        @if($siswa->pekerjaan_ibu)
                        <div class="flex">
                            <div class="w-1/3 text-pink-600 dark:text-pink-400">Pekerjaan</div>
                            <div class="w-2/3 text-gray-700 dark:text-gray-300">{{ $siswa->pekerjaan_ibu }}</div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center text-gray-700 dark:text-gray-300">
                    <i class="fas fa-phone-alt mr-2 text-green-500"></i>
                    <span class="font-medium">Telepon Orang Tua:</span>
                    <span class="ml-2">{{ $siswa->telepon_orangtua }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-school mr-2"></i>
                Data Sekolah
            </h3>
            
            <div class="space-y-4">
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Kelas</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        @if($siswa->kelas)
                            <div class="font-medium">{{ $siswa->kelas->nama_kelas }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ $siswa->kelas->tingkat }} • {{ $siswa->kelas->jurusan }}
                                @if($siswa->kelas->guru)
                                    <br>Wali Kelas: {{ $siswa->kelas->guru->nama }}
                                @endif
                            </div>
                        @else
                            <span class="text-gray-500 dark:text-gray-400">Belum ada kelas</span>
                        @endif
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Status</div>
                    <div class="w-2/3">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                            @if($siswa->status == 'aktif') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                            @elseif($siswa->status == 'alumni') bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200
                            @elseif($siswa->status == 'pindah') bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                            @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200 @endif">
                            <i class="fas fa-circle mr-1 text-xs"></i>
                            {{ ucfirst($siswa->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                <i class="fas fa-info-circle mr-2"></i>
                Informasi Tambahan
            </h3>
            
            <div class="space-y-4">
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Data Dibuat</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ $siswa->created_at->translatedFormat('d F Y, H:i') }}
                    </div>
                </div>
                
                <div class="flex">
                    <div class="w-1/3 text-gray-500 dark:text-gray-400">Terakhir Diperbarui</div>
                    <div class="w-2/3 text-gray-800 dark:text-white">
                        {{ $siswa->updated_at->translatedFormat('d F Y, H:i') }}
                        <span class="text-gray-500 dark:text-gray-400 text-sm ml-2">
                            ({{ $siswa->updated_at->diffForHumans() }})
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8 flex justify-between items-center">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-clock mr-1"></i>
                Data diperbarui: {{ $siswa->updated_at->diffForHumans() }}
            </p>
        </div>
        
        <div class="flex space-x-2">
            <a href="{{ route('siswa.edit', $siswa) }}" 
               class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>Edit Data
            </a>
            
            <form action="{{ route('siswa.destroy', $siswa) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="button" 
                        onclick="confirmDelete('{{ $siswa->nama }}', this)"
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
                Apakah Anda yakin ingin menghapus data siswa <span id="deleteName" class="font-semibold text-gray-700 dark:text-gray-300"></span>?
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