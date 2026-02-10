@php
    $users = $status ?? [];
    $count = $users['count'] ?? 0;
    $color = 'blue';
@endphp

<div class="p-5 rounded-xl bg-gradient-to-r from-gray-50 to-white dark:from-gray-800 dark:to-gray-900 border border-gray-200 dark:border-gray-700 hover:border-{{ $color }}-300 dark:hover:border-{{ $color }}-700 transition-colors duration-200">
    <div class="flex items-center justify-between mb-4">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400 font-medium">Users Online</p>
            <h4 class="text-2xl font-bold text-gray-800 dark:text-white mt-1">
                <span x-text="onlineCount">{{ $count }}</span> Active
            </h4>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1" x-text="onlineMessage">
                {{ $users['message'] ?? 'No users online' }}
            </p>
        </div>
        <div class="relative">
            <div class="w-12 h-12 bg-{{ $color }}-100 dark:bg-{{ $color }}-900/30 rounded-full flex items-center justify-center">
                <i class="fas {{ $users['icon'] ?? 'fa-users' }} text-{{ $color }}-600 dark:text-{{ $color }}-400 text-xl"></i>
            </div>
            <div class="absolute -top-1 -right-1 w-4 h-4 bg-{{ $color }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
        </div>
    </div>
    
    <div class="space-y-4">
        
        <div class="flex -space-x-2">
            @for($i = 0; $i < min($count, 5); $i++)
                <div class="w-8 h-8 bg-gradient-to-br from-{{ ['purple','blue','green','yellow','pink'][$i] }}-500 to-{{ ['pink','cyan','emerald','orange','rose'][$i] }}-500 rounded-full border-2 border-white dark:border-gray-800"></div>
            @endfor
            @if($count > 5)
                <div class="w-8 h-8 bg-gray-300 dark:bg-gray-700 rounded-full border-2 border-white dark:border-gray-800 flex items-center justify-center text-xs font-bold">
                    +{{ $count - 5 }}
                </div>
            @endif
        </div>

        @if(isset($users['users']) && count($users['users']) > 0)
        <div class="space-y-2 pt-2 border-t border-gray-100 dark:border-gray-700">
            <p class="text-xs text-gray-500">Currently online:</p>
            <div class="space-y-1">
                @foreach($users['users'] as $user)
                <div class="flex items-center text-sm">
                    <div class="w-6 h-6 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-full mr-2"></div>
                    <span class="text-gray-700 dark:text-gray-300">{{ $user->name }}</span>
                    <span class="text-xs text-gray-500 ml-auto">{{ $user->role ?? 'User' }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="pt-3 border-t border-gray-100 dark:border-gray-700">
            <span class="text-xs text-gray-400">
                Updated: {{ \Carbon\Carbon::parse($users['last_checked'] ?? now())->diffForHumans() }}
            </span>
        </div>
    </div>
</div>