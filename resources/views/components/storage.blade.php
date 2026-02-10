@php
    $storage = $status ?? [];
    $percentage = $storage['percentage'] ?? 0;
    $color = 'yellow';
@endphp

<div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200">
    <div class="flex items-center justify-between mb-4">
        <div>
            <div class="flex items-center gap-2">
                <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Storage</p>
                @if(!($storage['is_real'] ?? false))
                    <span class="text-xs px-2 py-1 rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300">
                        DEMO
                    </span>
                @endif
            </div>
            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">
                {{ $storage['used_formatted'] ?? '0 GB' }} / {{ $storage['total_formatted'] ?? '0 GB' }}
            </h4>
        </div>
        <div class="relative">
            <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                <i class="fas {{ $storage['icon'] ?? 'fa-hdd' }} text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
            </div>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
        </div>
    </div>
    
    <div class="space-y-3">
        <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400">
            <span>{{ $percentage }}% used</span>
            <span>{{ 100 - $percentage }}% free</span>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
            <div class="bg-{{ $color }}-500 h-2.5 rounded-full transition-all duration-500" 
                 :style="'width: ' + storagePercentage + '%'"
                 style="width: {{ $percentage }}%"></div>
        </div>
        
        <!-- Breakdown -->
        @if(isset($storage['breakdown']) && count($storage['breakdown']) > 0)
        <div class="text-xs text-gray-500 dark:text-gray-400 space-y-2 pt-2">
            @foreach($storage['breakdown'] as $item)
                @if(($item['size_mb'] ?? 0) > 0)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-{{ $item['color'] ?? 'gray' }}-500 rounded-full mr-2"></div>
                        <span>{{ $item['name'] }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span>{{ $item['size_mb'] }} MB</span>
                        <span class="text-gray-400">({{ $item['percentage'] }}%)</span>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
        @endif
        
        <!-- Status -->
        <div class="flex justify-between items-center pt-3 border-t border-gray-100 dark:border-gray-700">
            <span class="text-xs text-gray-500">
                {{ $storage['free_gb'] ?? 0 }} GB available
            </span>
            <span class="text-xs text-gray-400">
                Updated: {{ \Carbon\Carbon::parse($storage['last_checked'] ?? now())->diffForHumans() }}
            </span>
        </div>
    </div>
</div>