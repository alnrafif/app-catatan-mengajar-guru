<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class EnsureStorageLink extends Command
{
    protected $signature = 'storage:ensure-link';
    protected $description = 'Ensure storage link exists and is properly configured';

    public function handle()
    {
        $publicStorage = public_path('storage');
        $storagePublic = storage_path('app/public');

        if (!file_exists($publicStorage) || !is_link($publicStorage) || readlink($publicStorage) !== $storagePublic) {
            $this->info('Storage link is missing or invalid. Recreating...');

            if (file_exists($publicStorage)) {
                File::delete($publicStorage);
            }

            if (symlink($storagePublic, $publicStorage)) {
                $this->info('Storage link created successfully!');
            } else {
                $this->error('Failed to create storage link!');
                return 1;
            }
        } else {
            $this->info('Storage link is properly configured.');
        }

        return 0;
    }
}
