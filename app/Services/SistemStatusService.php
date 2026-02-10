<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Auth;

class SistemStatusService
{
    private $cacheDuration = 2;
    
    private $scanPaths;
    private $excludePaths;
    
    public function __construct()
    {
        $this->scanPaths = [
            ['path' => base_path(), 'name' => 'Project Files', 'color' => 'blue'],
            ['path' => storage_path(), 'name' => 'Storage', 'color' => 'green'],
            ['path' => public_path(), 'name' => 'Public Assets', 'color' => 'yellow'],
            ['path' => database_path(), 'name' => 'Database', 'color' => 'purple'],
            ['path' => resource_path(), 'name' => 'Resources', 'color' => 'pink'],
            ['path' => app_path(), 'name' => 'App Code', 'color' => 'indigo'],
        ];
        
        $this->excludePaths = [
            'vendor',
            'node_modules',
            '.git',
            '.idea',
            '.vscode',
            '.env',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/framework/views',
            'storage/logs/laravel.log',
        ];
    }
    
    public function getSystemStatus(): array
    {
        return [
            'database' => $this->getDatabaseStatus(),
            'storage' => $this->getStorageStats(),
            'users' => $this->getOnlineUsers(),
            'last_updated' => now()->toISOString(),
        ];
    }
    
    public function getDatabaseStatus(): array
    {
        $start = microtime(true);
        
        try {
            DB::connection()->getPdo();
            DB::select('SELECT 1');
            $responseTime = round((microtime(true) - $start) * 1000, 2);
            
            $dbSize = $this->getActualDatabaseSize();
            
            return [
                'status' => 'online',
                'response_time' => $responseTime,
                'message' => 'Database Status Normal (' . $responseTime . 'ms)',
                'size' => $dbSize,
                'icon' => 'fa-database',
                'color' => 'green',
                'last_checked' => now()->format('H:i:s'),
            ];
            
        } catch (\Exception $e) {
            return [
                'status' => 'offline',
                'response_time' => round((microtime(true) - $start) * 1000, 2),
                'message' => 'Database connection failed',
                'icon' => 'fa-database',
                'color' => 'red',
                'last_checked' => now()->format('H:i:s'),
            ];
        }
    }
    
    public function getStorageStats(): array
    {
        $totalBytes = 0;
        $breakdown = [];
        
        foreach ($this->scanPaths as $item) {
            if (is_dir($item['path'])) {
                $sizeBytes = $this->calculateFolderSize($item['path']);
                $totalBytes += $sizeBytes;
                
                $sizeMB = round($sizeBytes / 1024 / 1024, 2);
                $sizeGB = round($sizeBytes / 1024 / 1024 / 1024, 3);
                
                $breakdown[] = [
                    'name' => $item['name'],
                    'color' => $item['color'],
                    'path' => $this->getRelativePath($item['path']),
                    'size_bytes' => $sizeBytes,
                    'size_mb' => $sizeMB,
                    'size_gb' => $sizeGB,
                    'files_count' => $this->countFilesInPath($item['path']),
                    'formatted' => $sizeMB > 1024 ? 
                        number_format($sizeGB, 2) . ' GB' : 
                        number_format($sizeMB, 1) . ' MB',
                ];
            }
        }
        
        $usedGB = round($totalBytes / 1024 / 1024 / 1024, 3);
        $totalGB = max(10, ceil($usedGB * 1.5));
        
        $percentage = $totalGB > 0 ? 
            min(round(($usedGB / $totalGB) * 100, 1), 100) : 0;
        
        foreach ($breakdown as &$item) {
            $item['percentage'] = $totalBytes > 0 ? 
                round(($item['size_bytes'] / $totalBytes) * 100, 1) : 0;
        }
        
        usort($breakdown, function($a, $b) {
            return $b['size_bytes'] <=> $a['size_bytes'];
        });
        
        $totalFiles = array_sum(array_column($breakdown, 'files_count'));
        
        return [
            'used_gb' => $usedGB,
            'total_gb' => $totalGB,
            'percentage' => $percentage,
            'free_gb' => max($totalGB - $usedGB, 0),
            'used_formatted' => number_format($usedGB, 2) . ' GB',
            'total_formatted' => $totalGB . ' GB',
            'total_bytes' => $totalBytes,
            'total_files' => $totalFiles,
            'breakdown' => $breakdown,
            'is_real' => true,
            'icon' => 'fa-hdd',
            'color' => $this->getStorageColor($percentage),
            'last_checked' => now()->format('H:i:s'),
        ];
    }
    
    private function calculateFolderSize(string $path): int
    {
        if (!is_dir($path) || !is_readable($path)) {
            return 0;
        }
        
        $size = 0;
        
        try {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator(
                    $path, 
                    \FilesystemIterator::SKIP_DOTS | \FilesystemIterator::FOLLOW_SYMLINKS
                ),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            
            foreach ($iterator as $file) {
                if ($this->shouldExcludePath($file->getPathname())) {
                    continue;
                }
                
                if ($file->isFile() && $file->isReadable()) {
                    $size += $file->getSize();
                }
            }
        } catch (\Exception $e) {
        }
        
        return $size;
    }
    
    private function countFilesInPath(string $path): int
    {
        if (!is_dir($path) || !is_readable($path)) {
            return 0;
        }
        
        $count = 0;
        
        try {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator(
                    $path, 
                    \FilesystemIterator::SKIP_DOTS | \FilesystemIterator::FOLLOW_SYMLINKS
                ),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            
            foreach ($iterator as $file) {
                if ($this->shouldExcludePath($file->getPathname())) {
                    continue;
                }
                
                if ($file->isFile() && $file->isReadable()) {
                    $count++;
                }
            }
        } catch (\Exception $e) {
        }
        
        return $count;
    }
    
    private function shouldExcludePath(string $path): bool
    {
        $relativePath = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $path);
        
        foreach ($this->excludePaths as $exclude) {
            if (strpos($relativePath, $exclude) === 0 || 
                strpos($path, $exclude) !== false) {
                return true;
            }
        }
        
        $basename = basename($path);
        if ($basename[0] === '.') {
            return true;
        }
        
        return false;
    }
    
    private function getRelativePath(string $path): string
    {
        return str_replace(base_path() . DIRECTORY_SEPARATOR, '', $path);
    }
    
    private function getStorageColor(float $percentage): string
    {
        if ($percentage >= 90) return 'red';
        if ($percentage >= 75) return 'orange';
        if ($percentage >= 50) return 'yellow';
        return 'green';
    }
    
    private function getActualDatabaseSize(): string
    {
        try {
            if (DB::connection()->getDriverName() === 'mysql') {
                $result = DB::select("
                    SELECT 
                        ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) as size_mb
                    FROM information_schema.tables 
                    WHERE table_schema = ?
                ", [DB::connection()->getDatabaseName()]);
                
                $sizeMB = $result[0]->size_mb ?? 0;
                return $sizeMB > 1024 ? 
                    round($sizeMB / 1024, 2) . ' GB' : 
                    $sizeMB . ' MB';
            }
        } catch (\Exception $e) {
        }
        
        return 'Unknown';
    }
    
    public function getOnlineUsers(): array
    {
        return Cache::remember('online_users', 30, function () {
            $users = [];
            
            if (Auth::check()) {
                $currentUser = Auth::user();
                $users[] = [
                    'id' => $currentUser->id,
                    'name' => $currentUser->name,
                    'email' => $currentUser->email,
                ];
            }
            
            $count = count($users);
            
            return [
                'count' => $count,
                'users' => $users,
                'icon' => 'fa-users',
                'color' => 'blue',
                'message' => $count . ' Users' . ($count !== 1 ? 's' : '') . ' Online',
                'last_checked' => now()->format('H:i:s'),
            ];
        });
    }
    
    public function refreshAll(): void
    {
        Cache::forget('system_status_full');
        Cache::forget('online_users');
    }
    
    public function getFileBreakdown(int $limit = 20): array
    {
        $largeFiles = [];
        
        try {
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator(
                    base_path(), 
                    \FilesystemIterator::SKIP_DOTS | \FilesystemIterator::FOLLOW_SYMLINKS
                ),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            
            foreach ($iterator as $file) {
                if ($file->isFile() && $file->isReadable()) {
                    if ($this->shouldExcludePath($file->getPathname())) {
                        continue;
                    }
                    
                    $size = $file->getSize();
                    if ($size > 1024 * 1024) {
                        $largeFiles[] = [
                            'path' => $this->getRelativePath($file->getPathname()),
                            'size' => $size,
                            'size_mb' => round($size / 1024 / 1024, 2),
                            'modified' => date('Y-m-d H:i:s', $file->getMTime()),
                        ];
                    }
                }
                
                if (count($largeFiles) >= $limit * 2) {
                    break;
                }
            }
            
            usort($largeFiles, function($a, $b) {
                return $b['size'] <=> $a['size'];
            });
            
            $largeFiles = array_slice($largeFiles, 0, $limit);
            
        } catch (\Exception $e) {
        }
        
        return $largeFiles;
    }
}