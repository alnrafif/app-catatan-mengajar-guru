@extends('layouts.app')

@section('title', 'History')

@section('content')
<style>
/* Prevent tab flash on page load */
.tab-content {
    opacity: 0;
    transition: opacity 0.1s ease-in-out;
}
.tab-content.loaded {
    opacity: 1;
}
</style>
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
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm">

                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex -mb-px">
                        <button id="activity-tab" class="flex-1 px-4 py-3 text-center font-medium text-sm border-b-2 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 transition-colors duration-200 border-blue-500 text-blue-600 dark:text-blue-400" onclick="showSection('activity')">
                            <i class="fas fa-list mr-2"></i>
                            Logs Aktivitas
                        </button>
                        <button id="system-tab" class="flex-1 px-4 py-3 text-center font-medium text-sm border-b-2 hover:text-gray-700 dark:hover:text-gray-300 hover:border-gray-300 dark:hover:border-gray-600 transition-colors duration-200 border-transparent text-gray-500 dark:text-gray-400" onclick="showSection('system')">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Login History
                        </button>
                    </nav>
                </div>

                <div id="activity-section" class="p-6">

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                        <form method="GET" action="{{ route('histori.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <input type="hidden" name="tab" value="activity">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">User</label>
                                <input type="text" name="user" value="{{ request('user') }}" placeholder="Cari user..." 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aksi</label>
                                <select name="action" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                                    <option value="">Semua Aksi</option>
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
                                <a href="{{ route('histori.index', ['tab' => 'activity']) }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pengguna</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Lihat</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($activityLogs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            {{ $log->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-semibold">
                                                        {{ substr($log->user_name ?? 'Unknown', 0, 1) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->user_name ?? 'Unknown User' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-200">
                                                {{ \App\Models\AktivitasLog::getActionLabel($log->action) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                            {{ $log->description }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                                            <a href="#" class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                                Lihat
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada data aktivitas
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

                <div id="system-section" class="p-6 hidden">

                    <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 mb-6">
                        <form method="GET" action="{{ route('histori.index') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <input type="hidden" name="tab" value="system">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Mulai</label>
                                <input type="date" name="system_start_date" value="{{ request('system_start_date') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tanggal Akhir</label>
                                <input type="date" name="system_end_date" value="{{ request('system_end_date') }}" 
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Aksi</label>
                                <select name="system_action" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                                    <option value="">Semua Aksi</option>
                                    <option value="login" {{ request('system_action') == 'login' ? 'selected' : '' }}>Login</option>
                                    <option value="logout" {{ request('system_action') == 'logout' ? 'selected' : '' }}>Logout</option>
                                    <option value="login_failed" {{ request('system_action') == 'login_failed' ? 'selected' : '' }}>Login Gagal</option>
                                </select>
                            </div>

                            <div class="md:col-span-4 flex justify-end space-x-2 mt-4">
                                <a href="{{ route('histori.index', ['tab' => 'system']) }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pengguna</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Deskripsi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Ip Address</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse($systemLogs as $log)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                            {{ $log->created_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-8 w-8">
                                                    <div class="h-8 w-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-xs font-semibold">
                                                        {{ substr($log->user_name ?? 'Unknown', 0, 1) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $log->user_name ?? 'Unknown User' }}</div>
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

                    @if(isset($systemLogs) && method_exists($systemLogs, 'hasPages') && $systemLogs->hasPages())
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
// Simple section switching
function showSection(section) {
    const activitySection = document.getElementById('activity-section');
    const systemSection = document.getElementById('system-section');
    const activityTab = document.getElementById('activity-tab');
    const systemTab = document.getElementById('system-tab');

    // Hide both sections
    activitySection.classList.add('hidden');
    systemSection.classList.add('hidden');

    // Reset tab styles
    activityTab.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
    activityTab.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    systemTab.classList.remove('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
    systemTab.classList.add('border-transparent', 'text-gray-500', 'dark:text-gray-400');

    // Show selected section
    if (section === 'activity') {
        activitySection.classList.remove('hidden');
        activityTab.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        activityTab.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    } else {
        systemSection.classList.remove('hidden');
        systemTab.classList.add('border-blue-500', 'text-blue-600', 'dark:text-blue-400');
        systemTab.classList.remove('border-transparent', 'text-gray-500', 'dark:text-gray-400');
    }
}

// Auto-refresh filter functionality
document.addEventListener('DOMContentLoaded', function() {
    // Set initial tab based on URL parameter
    const urlParams = new URLSearchParams(window.location.search);
    const initialTab = urlParams.get('tab') || 'activity';
    showSection(initialTab);

    // Get all filter forms
    const activityForm = document.querySelector('#activity-section form');
    const systemForm = document.querySelector('#system-section form');

    // Setup auto-refresh for activity form
    if (activityForm) {
        const userInput = activityForm.querySelector('input[name="user"]');
        const actionSelect = activityForm.querySelector('select[name="action"]');
        const startDateInput = activityForm.querySelector('input[name="start_date"]');
        const endDateInput = activityForm.querySelector('input[name="end_date"]');

        // Auto-submit on user input with debounce
        let userTimeout;
        if (userInput) {
            userInput.addEventListener('input', function() {
                clearTimeout(userTimeout);
                userTimeout = setTimeout(() => {
                    // Add tab parameter to form
                    const tabInput = document.createElement('input');
                    tabInput.type = 'hidden';
                    tabInput.name = 'tab';
                    tabInput.value = 'activity';
                    activityForm.appendChild(tabInput);
                    activityForm.submit();
                }, 500);
            });
        }

        // Auto-submit on dropdown change
        if (actionSelect) {
            actionSelect.addEventListener('change', function() {
                // Add tab parameter to form
                const tabInput = document.createElement('input');
                tabInput.type = 'hidden';
                tabInput.name = 'tab';
                tabInput.value = 'activity';
                activityForm.appendChild(tabInput);
                activityForm.submit();
            });
        }

        // Auto-submit on date change
        if (startDateInput) {
            startDateInput.addEventListener('change', function() {
                const tabInput = document.createElement('input');
                tabInput.type = 'hidden';
                tabInput.name = 'tab';
                tabInput.value = 'activity';
                activityForm.appendChild(tabInput);
                activityForm.submit();
            });
        }

        if (endDateInput) {
            endDateInput.addEventListener('change', function() {
                const tabInput = document.createElement('input');
                tabInput.type = 'hidden';
                tabInput.name = 'tab';
                tabInput.value = 'activity';
                activityForm.appendChild(tabInput);
                activityForm.submit();
            });
        }
    }

    // Setup auto-refresh for system form
    if (systemForm) {
        const systemActionSelect = systemForm.querySelector('select[name="system_action"]');
        const systemStartDateInput = systemForm.querySelector('input[name="system_start_date"]');
        const systemEndDateInput = systemForm.querySelector('input[name="system_end_date"]');

        // Auto-submit on dropdown change
        if (systemActionSelect) {
            systemActionSelect.addEventListener('change', function() {
                systemForm.submit();
            });
        }

        if (systemStartDateInput) {
            systemStartDateInput.addEventListener('change', function() {
                systemForm.submit();
            });
        }

        if (systemEndDateInput) {
            systemEndDateInput.addEventListener('change', function() {
                systemForm.submit();
            });
        }
    }
});
</script>
@endsection
