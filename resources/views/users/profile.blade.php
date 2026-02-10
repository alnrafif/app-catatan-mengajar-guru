@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<main class="flex-1 overflow-auto p-4 md:p-6">
    <div class="max-w-4xl mx-auto">

        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">Profil Saya</h1>
                    <p class="text-gray-600 dark:text-gray-400">Informasi lengkap profil akun</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition-colors duration-200">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden mb-6">

            <div class="relative h-32 bg-gradient-to-r 
                @if($user->role === 'admin') from-red-500 to-pink-600
                @elseif($user->role === 'guru') from-purple-500 to-indigo-600
                @else from-green-500 to-teal-600
                @endif"
                @if($user->banner) 
                style="background-image: url('{{ asset('storage/' . $user->banner) }}') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important;" 
                @endif>

                @if(!$user->banner)
                <div class="absolute inset-0 bg-gradient-to-r 
                    @if($user->role === 'admin') from-red-500 to-pink-600
                    @elseif($user->role === 'guru') from-purple-500 to-indigo-600
                    @else from-green-500 to-teal-600
                    @endif"></div>
                @endif
            </div>

            <div class="px-6 pb-6 relative">

                <div class="relative -mt-16 mb-4">
                    <div class="flex flex-col md:flex-row items-start md:items-center">

                        <div class="relative mb-4 md:mb-0 md:mr-6">
                            @if($user->role === 'guru' && isset($user->guru) && $user->guru->foto)
                                <img src="{{ asset('storage/' . $user->guru->foto) }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover shadow-lg z-10">
                            @elseif($user->role === 'siswa' && isset($user->siswa) && $user->siswa->foto)
                                <img src="{{ asset('storage/' . $user->siswa->foto) }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover shadow-lg z-10">
                            @elseif($user->role === 'admin' && $user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 object-cover shadow-lg z-10">
                            @else
                                <div class="w-32 h-32 rounded-full border-4 border-white dark:border-gray-800 bg-gradient-to-r 
                                    @if($user->role === 'admin') from-red-500 to-pink-600
                                    @elseif($user->role === 'guru') from-purple-500 to-indigo-600
                                    @else from-green-500 to-teal-600
                                    @endif
                                    flex items-center justify-center text-white text-4xl font-bold shadow-lg z-10">
                                    {{ substr($user->name, 0, 1) }}
                                </div>
                            @endif
                        </div>

                        <div class="flex-1">
                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">{{ $user->name }}</h2>
                                    <p class="text-gray-600 dark:text-gray-400">
                                        <i class="fas fa-envelope mr-1"></i>{{ $user->email }}
                                    </p>
                                    <div class="flex items-center mt-2 space-x-4">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                             @if($user->status === 'active') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                             @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200
                                             @endif
                                            ">
                                            <i class="fas fa-circle mr-1 text-xs"></i>
                                            {{ ucfirst($user->status) }}
                                        </span>
                                        <span class="text-gray-600 dark:text-gray-400">
                                            <i class="fas fa-user-tag mr-1"></i>{{ ucfirst($user->role) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 md:mt-0 text-right">
                                    <p class="text-gray-600 dark:text-gray-400">Bergabung</p>
                                    <p class="text-lg font-semibold text-gray-800 dark:text-white">
                                        {{ $user->created_at->format('d F Y') }}
                                    </p>
                                </div>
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
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Nama Lengkap</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            {{ $user->name }}
                        </div>
                    </div>

                    <div class="flex">
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Email</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            <i class="fas fa-envelope mr-2 text-blue-500"></i>
                            {{ $user->email }}
                        </div>
                    </div>

                    <div class="flex">
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Role</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                 @if($user->role === 'admin') bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200
                                 @elseif($user->role === 'guru') bg-purple-100 dark:bg-purple-900/30 text-purple-800 dark:text-purple-200
                                 @else bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                 @endif
                                ">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    <i class="fas fa-cog mr-2"></i>
                    Informasi Akun
                </h3>

                <div class="space-y-4">
                    <div class="flex items-center">
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Status</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                 @if($user->status === 'active') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                                 @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200
                                 @endif
                                ">
                                <i class="fas fa-circle mr-1 text-xs"></i>
                                {{ ucfirst($user->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center">
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Email Verified</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            @if($user->email_verified_at)
                                <i class="fas fa-check-circle mr-2 text-green-500"></i>
                                <span class="text-green-600 dark:text-green-400">Terverifikasi</span>
                            @else
                                <i class="fas fa-times-circle mr-2 text-red-500"></i>
                                <span class="text-red-600 dark:text-red-400">Belum Terverifikasi</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex">
                        <div class="w-1/3 text-gray-500 dark:text-gray-400">Bergabung</div>
                        <div class="w-2/3 text-gray-800 dark:text-white">
                            <i class="fas fa-calendar mr-2 text-blue-500"></i>
                            {{ $user->created_at->format('d F Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-6 lg:col-span-2">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4 pb-2 border-b border-gray-200 dark:border-gray-700">
                    <i class="fas fa-info-circle mr-2"></i>
                    Informasi Tambahan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">User ID</h4>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">
                            <i class="fas fa-hashtag text-blue-500 mr-2"></i>
                            #{{ $user->id }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Terakhir Update</h4>
                        <p class="text-lg font-semibold text-gray-800 dark:text-white">
                            {{ $user->updated_at->diffForHumans() }}
                        </p>
                    </div>

                    <div>
                        <h4 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Akun Aktif</h4>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                             @if($user->status === 'active') bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                             @else bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200
                             @endif
                            ">
                            <i class="fas fa-circle mr-1 text-xs"></i>
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    <i class="fas fa-clock mr-1"></i>
                    Data diperbarui: {{ $user->updated_at->diffForHumans() }}
                </p>
            </div>
            </div>
        </div>
    </div>
</main>
@endsection
