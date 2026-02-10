<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    
    public function run(): void
    {
        $defaultSettings = [
            [
                'key' => 'school_name',
                'value' => 'Admin Sekolah',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Nama aplikasi yang ditampilkan di navbar',
            ],
            [
                'key' => 'app_short_name',
                'value' => 'Admin Sekolah',
                'type' => 'text',
                'group' => 'general',
                'description' => 'Nama singkatan aplikasi yang ditampilkan di sidebar',
            ],
            [
                'key' => 'school_description',
                'value' => 'Sistem Informasi',
                'type' => 'textarea',
                'group' => 'general',
                'description' => 'Deskripsi singkat tentang aplikasi',
            ],
            [
                'key' => 'permission_admin_access',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'permissions',
                'description' => 'Administrator access to all features',
            ],
            [
                'key' => 'permission_guru_access',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'permissions',
                'description' => 'Guru access to teaching features',
            ],
            [
                'key' => 'permission_kegiatan',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'permissions',
                'description' => 'Guru access to kegiatan mengajar features',
            ],
            [
                'key' => 'theme_dark_mode',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'appearance',
                'description' => 'Dark mode toggle for the application',
            ],
            [
                'key' => 'sidebar_style',
                'value' => 'default',
                'type' => 'text',
                'group' => 'appearance',
                'description' => 'Sidebar display style',
            ],
        ];

        foreach ($defaultSettings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
