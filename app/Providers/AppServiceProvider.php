<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Auto-create storage link if not exists
        if (!file_exists(public_path('storage'))) {
            try {
                $this->createStorageLink();
            } catch (\Exception $e) {
                // Silent fail, will be handled by fix_storage.php
            }
        }
    }

    private function createStorageLink(): void
    {
        $target = storage_path('app/public');
        $link = public_path('storage');
        
        // Try different methods for cross-platform compatibility
        $methods = [
            fn() => symlink($target, $link),
            fn() => $this->createJunction($target, $link),
            fn() => $this->createDirectoryCopy($target, $link)
        ];
        
        foreach ($methods as $method) {
            try {
                $method();
                break;
            } catch (\Exception $e) {
                continue;
            }
        }
    }

    private function createJunction($target, $link): void
    {
        if (function_exists('exec') && strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $cmd = 'mklink /J "' . str_replace('/', '\\', $link) . '" "' . str_replace('/', '\\', $target) . '"';
            exec($cmd, $output, $return);
            if ($return !== 0) {
                throw new \Exception('Junction creation failed');
            }
        } else {
            throw new \Exception('Junction not supported');
        }
    }

    private function createDirectoryCopy($target, $link): void
    {
        mkdir($link, 0755, true);
        $this->copyDirectory($target, $link);
    }

    private function copyDirectory($source, $destination): void
    {
        if (!is_dir($destination)) {
            mkdir($destination, 0755, true);
        }
        
        $files = array_diff(scandir($source), ['.', '..']);
        foreach ($files as $file) {
            $sourcePath = $source . '/' . $file;
            $destPath = $destination . '/' . $file;
            
            if (is_dir($sourcePath)) {
                $this->copyDirectory($sourcePath, $destPath);
            } else {
                copy($sourcePath, $destPath);
            }
        }
    }
}
