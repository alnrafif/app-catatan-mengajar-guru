<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class SettingController extends Controller
{
    
    public function index(): View
    {
        $settings = Setting::getByGroup('general');

        $appShortName = Setting::get('app_short_name', 'Aplikasi Absensi');
        $schoolDescription = Setting::get('school_description', 'Sistem Informasi');
        $currentLogo = Setting::get('school_logo');

        $permissions = [
            'permission_dashboard' => Setting::get('permission_dashboard'),
            'permission_data_guru' => Setting::get('permission_data_guru'),
            'permission_data_siswa' => Setting::get('permission_data_siswa'),
            'permission_data_kelas' => Setting::get('permission_data_kelas'),
            'permission_mapel' => Setting::get('permission_mapel'),
            'permission_manajemen_akun' => Setting::get('permission_manajemen_akun'),
            'permission_histori' => Setting::get('permission_histori'),
            'permission_jadwal_pelajaran' => Setting::get('permission_jadwal_pelajaran'),
            'permission_fitur_web' => Setting::get('permission_fitur_web'),
            'permission_pengaturan' => Setting::get('permission_pengaturan'),
            'permission_absensi' => Setting::get('permission_absensi'),
            'permission_kegiatan' => Setting::get('permission_kegiatan'),
            'permission_laporan' => Setting::get('permission_laporan'),
            'permission_jadwal' => Setting::get('permission_jadwal'),
            'permission_profile' => Setting::get('permission_profile'),
        ];
        
        return view('settings.index', compact('appShortName', 'schoolDescription', 'currentLogo', 'permissions'));
    }

    public function update(Request $request): RedirectResponse
    {

        Log::info('All request data: ' . json_encode($request->all()));
        
        $request->validate([
            'app_short_name' => $request->has('app_short_name') ? 'required|string|max:20' : 'nullable|string|max:20',
            'school_description' => 'nullable|string|max:20',
            'school_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'permissions' => 'array',
            'permissions.*' => 'boolean',
            'theme_dark_mode' => 'boolean',
            'sidebar_style' => 'in:default,compact,expanded',
        ]);

        if ($request->has('app_short_name')) {
            Setting::set('app_short_name', $request->app_short_name);
        }

        if ($request->has('school_description')) {
            Setting::set('school_description', $request->school_description);
        }

        Setting::set('theme_dark_mode', $request->boolean('theme_dark_mode') ? '1' : '0');
        Setting::set('sidebar_style', $request->sidebar_style ?? 'default');

        Log::info('All request data: ' . json_encode($request->all()));

        if ($request->has('permissions') && is_array($request->permissions)) {
            foreach ($request->permissions as $key => $value) {

                $permissionValue = ($value === '1' || $value === true || $value === 'true') ? '1' : '0';
                Setting::set($key, $permissionValue);

                Log::info('Processing permission: ' . $key . ' with value: ' . $value);
                Log::info('Saved permission: ' . $key . ' with value: ' . $permissionValue);
            }
        }

        if ($request->hasFile('school_logo')) {
            try {

                $oldLogo = Setting::get('school_logo');
                if ($oldLogo && file_exists(storage_path('app/public/' . $oldLogo))) {
                    unlink(storage_path('app/public/' . $oldLogo));
                    Log::info('Old logo deleted: ' . $oldLogo);
                }

                $logo = $request->file('school_logo');
                $logoName = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
                $logoPath = $logo->store('settings', 'public');
                
                Log::info('New logo uploaded: ' . $logoPath);
                Setting::set('school_logo', $logoPath);
                
            } catch (\Exception $e) {
                Log::error('Logo upload failed: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gagal mengupload logo: ' . $e->getMessage());
            }
        }

        $tab = 'main';

        if ($request->input('form_type') === 'permissions') {
            $tab = 'roles';
        }

        elseif ($request->has('app_short_name') || $request->has('school_description') || $request->hasFile('school_logo')) {
            $tab = 'main';
        }

        elseif ($request->has('theme_dark_mode') || $request->has('sidebar_style')) {
            $tab = 'appearance';
        }

        return redirect()->route('settings.index', ['tab' => $tab])
            ->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}
