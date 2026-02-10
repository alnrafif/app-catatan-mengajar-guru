@extends('layouts.app')

@section('title', 'Detail Akun')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col md:flex-row md:items-center justify-between">
        <div class="flex items-center space-x-4">

            <div class="flex-shrink-0">
                @if($user->role === 'admin' && $user->avatar)
                    <img src="{{ asset('storage/' . $user->avatar) }}" 
                         alt="{{ $user->name }}" 
                         class="h-20 w-20 rounded-full object-cover ring-4 ring-red-500 shadow-lg"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';">
                @elseif($user->role === 'guru' && $user->guru && $user->guru->foto)
                    <img src="{{ asset('storage/' . $user->guru->foto) }}" 
                         alt="{{ $user->name }}" 
                         class="h-20 w-20 rounded-full object-cover ring-4 ring-purple-500 shadow-lg"
                         onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';">
                @else
                    @if($user->role === 'admin')
                        <div class="h-20 w-20 rounded-full bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center shadow-lg">
                            <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @else
                        <div class="h-20 w-20 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center shadow-lg">
                            <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                        </div>
                    @endif
                @endif
            </div>

            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Detail Akun</h1>
                <p class="text-gray-600 dark:text-gray-400">Informasi lengkap akun: {{ $user->name }}</p>
            </div>
        </div>

        <div class="flex space-x-2 mt-4 md:mt-0">
            <a href="{{ route('users.edit', $user) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('users.reset-password.form', $user) }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-key mr-2"></i>
                Reset Password
            </a>
            @if($user->id !== auth()->id())
                <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            onclick="if(confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')) this.form.submit()"
                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-trash mr-2"></i>
                        Hapus
                    </button>
                </form>
            @endif
            <a href="{{ route('users.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user text-blue-600 dark:text-blue-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Informasi Dasar</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Nama</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Email</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">User ID</p>
                    <p class="font-medium text-gray-800 dark:text-white">#{{ $user->id }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-purple-100 dark:bg-purple-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-tag text-purple-600 dark:text-purple-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Role & Status</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Role</p>
                    @php
                        $roleColors = [
                            'admin' => 'red',
                            'guru' => 'purple'
                        ];
                        $roleLabels = [
                            'admin' => 'Administrator',
                            'guru' => 'Guru'
                        ];
                    @endphp
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        bg-{{ $roleColors[$user->role] }}-100 dark:bg-{{ $roleColors[$user->role] }}-900/30 
                        text-{{ $roleColors[$user->role] }}-800 dark:text-{{ $roleColors[$user->role] }}-200">
                        {{ $roleLabels[$user->role] }}
                    </span>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $user->status ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-900/30 text-gray-800 dark:text-gray-200' }}">
                        {{ $user->status ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-green-100 dark:bg-green-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar text-green-600 dark:text-green-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Tanggal</h3>
                </div>
            </div>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Dibuat</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->updated_at->format('d/m/Y H:i') }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center mb-4">
                <div class="w-12 h-12 bg-orange-100 dark:bg-orange-800 rounded-lg flex items-center justify-center">
                    <i class="fas fa-cog text-orange-600 dark:text-orange-400 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white">Aksi</h3>
                </div>
            </div>
            <div class="space-y-2">
                <a href="{{ route('users.edit', $user) }}" class="block w-full text-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit Akun
                </a>
                <a href="{{ route('users.reset-password.form', $user) }}" class="block w-full text-center px-3 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </a>
                @if($user->id !== auth()->id())
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline w-full">
                        @csrf
                        @method('DELETE')
                        <button type="button" 
                                onclick="if(confirm('Apakah Anda yakin ingin menghapus akun {{ $user->name }}?')) this.form.submit()"
                                class="w-full px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-medium transition-colors duration-200">
                            <i class="fas fa-trash mr-2"></i>Hapus Akun
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if($user->role === 'guru' && $user->guru)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                <i class="fas fa-chalkboard-teacher mr-2"></i>
                Informasi Guru
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">NIP</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->guru->nip ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Bidang Studi</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->guru->bidang_studi ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">No. Telepon</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->guru->telepon ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->guru->status ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal Bergabung</p>
                    <p class="font-medium text-gray-800 dark:text-white">
                        {{ $user->guru->tanggal_bergabung ? \Carbon\Carbon::parse($user->guru->tanggal_bergabung)->format('d/m/Y') : '-' }}
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Alamat</p>
                    <p class="font-medium text-gray-800 dark:text-white">{{ $user->guru->alamat ?? '-' }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
            <i class="fas fa-shield-alt mr-2"></i>
            Informasi Keamanan
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Email Terverifikasi</p>
                <p class="font-medium text-gray-800 dark:text-white">
                    {{ $user->email_verified_at ? 'Ya' : 'Belum' }}
                </p>
            </div>
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Remember Token</p>
                <p class="font-medium text-gray-800 dark:text-white">
                    {{ $user->remember_token ? 'Ada' : 'Tidak Ada' }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
