@extends('layouts.app')

@section('title', 'History')

@section('content')
<main class="flex-1 overflow-auto p-4 md:p-6">
    <div class="max-w-7xl mx-auto">

        <div class="mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white">History</h1>
                    <p class="text-gray-600 dark:text-gray-400">Logs aktivitas dan sistem</p>
                </div>
                <div class="flex space-x-2">

                </div>
            </div>
        </div>

        <div id="tabs" class="mb-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow overflow-hidden">
                <div class="flex border-b border-gray-200 dark:border-gray-700">
                    <button id="activity-tab" class="flex-1 px-4 py-3 text-center font-medium text-sm border-b-2 transition-colors duration-200 border-blue-500 text-blue-600 dark:text-blue-400" onclick="switchTab('activity')">
                        <i class="fas fa-user-clock mr-2"></i>
                        Logs Aktivitas
                    </button>
                    <button id="system-tab" class="flex-1 px-4 py-3 text-center font-medium text-sm border-b-2 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 transition-colors duration-200 border-transparent text-gray-500 dark:text-gray-400" onclick="switchTab('system')">
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login History
                    </button>
                </div>

                <div id="activity-content" class="p-6">

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                        <form method="GET" action="{{ route('aktivitas.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">User</label>
                                <input type="text" name="user" value="{{ request('user') }}" placeholder="Cari user..." 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aksi</label>
                                <select name="action" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                                    <option value="">Semua</option>
                                    @foreach($activityActions as $action)
                                        <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                            {{ \App\Models\AktivitasLog::getActionLabel($action) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai</label>
                                <input type="date" name="start_date" value="{{ request('start_date') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Akhir</label>
                                <input type="date" name="end_date" value="{{ request('end_date') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div class="md:col-span-4 flex justify-end space-x-2 mt-4">
                                <a href="{{ route('aktivitas.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
                                    Reset
                                </a>
                                <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
                                    <i class="fas fa-filter mr-2"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">IP Address</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($activityLogs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            {{ $log->created_at->format('d M Y H:i:s') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    @if($log->user && $log->user->avatar)
                                                        <img src="{{ asset('storage/' . $log->user->avatar) }}" 
                                                             alt="{{ $log->user_name }}" 
                                                             class="h-8 w-8 rounded-full object-cover">
                                                    @elseif($log->user && $log->user->role === 'guru' && isset($log->user->guru) && $log->user->guru->foto)
                                                        <img src="{{ asset('storage/' . $log->user->guru->foto) }}" 
                                                             alt="{{ $log->user_name }}" 
                                                             class="h-8 w-8 rounded-full object-cover">
                                                    @else
                                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-semibold">
                                                            {{ substr($log->user_name, 0, 1) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->user_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($log->action === 'login') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                                @elseif($log->action === 'logout') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200
                                                @elseif($log->action === 'login_failed') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                                @endif
                                            ">
                                                {{ \App\Models\AktivitasLog::getActionLabel($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $log->ip_address }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">

                                            <span class="text-gray-400">N/A</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data logs aktivitas
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($activityLogs->hasPages())
                        <div class="mt-4">
                            {{ $activityLogs->links() }}
                        </div>
                    @endif
                </div>

                <div id="system-content" class="p-6 hidden">

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                        <div class="text-center text-gray-500 dark:text-gray-400">
                            Filter untuk Login History sementara tidak tersedia
                        </div>
                    </div>

                    <div class="mb-4">
                        <h3 class="text-lg font-medium text-gray-800 dark:text-white">Login History</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Histori login pengguna</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-900">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Waktu</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">User</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">IP Address</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($systemLogs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            {{ $log->created_at->format('d M Y H:i:s') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    @if($log->user && $log->user->avatar)
                                                        <img src="{{ asset('storage/' . $log->user->avatar) }}" 
                                                             alt="{{ $log->user_name }}" 
                                                             class="h-8 w-8 rounded-full object-cover">
                                                    @elseif($log->user && $log->user->role === 'guru' && isset($log->user->guru) && $log->user->guru->foto)
                                                        <img src="{{ asset('storage/' . $log->user->guru->foto) }}" 
                                                             alt="{{ $log->user_name }}" 
                                                             class="h-8 w-8 rounded-full object-cover">
                                                    @else
                                                        <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-semibold">
                                                            {{ substr($log->user_name, 0, 1) }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->user_name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                @if($log->action === 'login') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200
                                                @elseif($log->action === 'logout') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200
                                                @elseif($log->action === 'login_failed') bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200
                                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200
                                                @endif
                                            ">
                                                {{ \App\Models\AktivitasLog::getActionLabel($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ $log->ip_address }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data login history
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($systemLogs->hasPages())
                        <div class="mt-4">
                            {{ $systemLogs->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function switchTab(tab) {
    const activityTab = document.getElementById('activity-tab');
    const systemTab = document.getElementById('system-tab');
    const activityContent = document.getElementById('activity-content');
    const systemContent = document.getElementById('system-content');

    if (tab === 'activity') {
        // Show activity tab
        activityTab.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        activityTab.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
        systemTab.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        systemTab.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');

        activityContent.classList.remove('hidden');
        systemContent.classList.add('hidden');
    } else {
        // Show system tab
        systemTab.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        systemTab.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
        activityTab.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        activityTab.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');

        systemContent.classList.remove('hidden');
        activityContent.classList.add('hidden');
    }
}

// Set active tab based on current route
document.addEventListener('DOMContentLoaded', function() {
    const currentRoute = window.location.pathname;
    if (currentRoute.includes('system-logs')) {
        switchTab('system');
    } else {
        switchTab('activity');
    }
});
</script>
@endsection
