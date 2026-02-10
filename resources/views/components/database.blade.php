@php
    $db = $status ?? [];
    $isOnline = ($db['status'] ?? '') === 'online';
    $responseTime = $db['response_time'] ?? 0;
    $color = $isOnline ? 'green' : 'red';
@endphp

<div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200"
     x-data="{ showDetails: false }">
    <div class="flex items-center justify-between mb-4">
        <div>
            <div class="flex items-center gap-2">
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Database</p>
                <span class="text-xs px-2 py-1 rounded-full bg-{{ $color }}-100 text-{{ $color }}-800 dark:bg-{{ $color }}-900 dark:text-{{ $color }}-300">
                    {{ $isOnline ? 'LIVE' : 'DOWN' }}
                </span>
            </div>
            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">
                {{ $isOnline ? 'Online' : 'Offline' }}
            </h4>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                <span x-text="responseTime">{{ $responseTime }}</span> ms
            </p>
        </div>
        <div class="relative">
            <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                <i class="fas {{ $db['icon'] ?? 'fa-database' }} text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
            </div>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
        </div>
    </div>
    
    <div class="space-y-3">
        <div class="flex items-center text-{{ $color }}-600 dark:text-{{ $color }}-400 text-sm">
            <i class="fas {{ $isOnline ? 'fa-check-circle' : 'fa-times-circle' }} mr-2"></i>
            <span>{{ $db['message'] ?? 'Checking...' }}</span>
        </div>

        <div x-show="showDetails" class="text-xs text-gray-500 dark:text-gray-400 space-y-1 pt-3 border-t border-gray-100 dark:border-gray-700">
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <span class="block">Driver:</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ $db['driver'] ?? 'Unknown' }}</span>
                </div>
                <div>
                    <span class="block">Connections:</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ $db['connections'] ?? 0 }}</span>
                </div>
                <div>
                    <span class="block">Version:</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ $db['version'] ?? 'Unknown' }}</span>
                </div>
                <div>
                    <span class="block">Database:</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ $db['database'] ?? 'Unknown' }}</span>
                </div>
            </div>
            @if(isset($db['metrics']))
            <div class="mt-2">
                <span class="block">Tables:</span>
                <span class="text-gray-700 dark:text-gray-300">{{ $db['metrics']['tables'] ?? 0 }}</span>
            </div>
            <div>
                <span class="block">Size:</span>
                <span class="text-gray-700 dark:text-gray-300">{{ $db['metrics']['size'] ?? 'Unknown' }}</span>
            </div>
            @endif
        </div>

        <div class="flex justify-between items-center pt-3 border-t border-gray-100 dark:border-gray-700">
            <button @click="showDetails = !showDetails" 
                    class="text-xs text-white dark:text-blue-400">
                <span x-text="showDetails ? 'Hide Details' : 'Show Details'"></span>
            </button>
            
            <span class="text-xs text-gray-400">
                Last: {{ \Carbon\Carbon::parse($db['last_checked'] ?? now())->diffForHumans() }}
            </span>
        </div>
    </div>
</div>