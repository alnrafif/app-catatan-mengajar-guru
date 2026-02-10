@extends('layouts.app')

@section('title', 'Reset Password')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Reset Password</h1>
            <p class="text-gray-600 dark:text-gray-400">Reset password untuk: {{ $user->name }}</p>
        </div>

        <a href="{{ route('users.show', $user) }}" class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-medium transition-colors duration-200">
            <i class="fas fa-arrow-left mr-2"></i>
            Kembali
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <div class="flex items-center space-x-4">
            <div class="flex-shrink-0">
                @if($user->role === 'admin')
                    <div class="h-16 w-16 rounded-full bg-gradient-to-r from-red-500 to-pink-600 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                @elseif($user->role === 'guru')
                    <div class="h-16 w-16 rounded-full bg-gradient-to-r from-purple-500 to-indigo-600 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                @else
                    <div class="h-16 w-16 rounded-full bg-gradient-to-r from-green-500 to-teal-600 flex items-center justify-center">
                        <span class="text-white text-2xl font-bold">{{ substr($user->name, 0, 1) }}</span>
                    </div>
                @endif
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h2>
                <p class="text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                <div class="mt-2 flex items-center space-x-2">
                    @php
                        $roleColors = [
                            'admin' => 'red',
                            'guru' => 'purple',
                            'siswa' => 'green'
                        ];
                        $roleLabels = [
                            'admin' => 'Administrator',
                            'guru' => 'Guru',
                            'siswa' => 'Siswa'
                        ];
                    @endphp
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        bg-{{ $roleColors[$user->role] }}-100 dark:bg-{{ $roleColors[$user->role] }}-900/30 
                        text-{{ $roleColors[$user->role] }}-800 dark:text-{{ $roleColors[$user->role] }}-200">
                        {{ $roleLabels[$user->role] }}
                    </span>
                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                        {{ $user->status ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200' : 'bg-gray-100 dark:bg-gray-900/30 text-gray-800 dark:text-gray-200' }}">
                        {{ $user->status ? 'Aktif' : 'Non-aktif' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg p-4">
        <div class="flex">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-yellow-400"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                    Perhatian: Reset Password
                </h3>
                <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
                    <p>Anda akan mereset password untuk akun <strong>{{ $user->name }}</strong>. User akan diminta untuk mengubah password saat login berikutnya.</p>
                    <p class="mt-1">Pastikan Anda memiliki izin untuk melakukan reset password pada akun ini.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">Konfirmasi Reset Password</h3>

        <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-400"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                        Informasi Reset Password
                    </h3>
                    <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                        <p>Password akan direset ke <strong>password123</strong></p>
                        <p class="mt-1">User dapat login dengan password default dan mengubahnya setelah login.</p>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('users.reset-password', $user) }}" method="POST" class="space-y-6">
            @csrf
            @method('POST')

            <div class="flex justify-end space-x-3">
                <a href="{{ route('users.show', $user) }}" 
                   class="px-6 py-2 bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-white rounded-lg font-medium hover:bg-gray-400 dark:hover:bg-gray-600 transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>
                    Batal
                </a>
                <button type="submit" 
                        onclick="return confirm('Apakah Anda yakin ingin mereset password {{ $user->name }} ke default?\n\nPassword: password123')"
                        class="px-6 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-key mr-2"></i>
                    Reset ke Default
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
