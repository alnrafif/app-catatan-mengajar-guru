<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Http\Requests\PasswordUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    
    public function edit(Request $request): View
    {
        $user = $request->user();

        if ($user->role === 'guru') {
            $user->load('guru');
        } elseif ($user->role === 'siswa') {
            $user->load('siswa');
        }
        
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updatePassword(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->route('profile.edit')
                ->with('error', 'Password saat ini tidak cocok.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        Log::info('Password updated for user', ['user_id' => $user->id]);

        return redirect()->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui!');
    }

    public function destroy(Request $request): RedirectResponse
    {

        if (Auth::user()->role === 'admin') {
            return redirect()->route('profile.edit')
                ->with('error', 'Akun admin tidak dapat dihapus. Akun admin dilindungi dari penghapusan.');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $user = $request->user();

        $defaultPassword = 'password123';
        $user->password = Hash::make($defaultPassword);
        $user->save();

        Auth::logout();
        
        return response()->json([
            'success' => true,
            'message' => 'Password berhasil direset ke default'
        ]);
    }

    public function uploadAvatar(Request $request): RedirectResponse
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = $request->user();

        \Log::info('Upload avatar attempt', [
            'user_id' => $user->id,
            'user_role' => $user->role,
            'has_avatar' => !empty($user->avatar),
            'file_uploaded' => $request->hasFile('avatar')
        ]);

        if ($user->role === 'guru' && $user->guru) {

            if ($user->guru->foto && file_exists(storage_path('app/public/' . $user->guru->foto))) {
                unlink(storage_path('app/public/' . $user->guru->foto));
            }

            $avatar = $request->file('avatar');
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = $avatar->store('avatars', 'public');

            $user->guru->update(['foto' => $avatarPath]);
            
            \Log::info('Avatar uploaded for guru', ['path' => $avatarPath]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil diupload!');
        }
        elseif ($user->role === 'siswa' && $user->siswa) {

            if ($user->siswa->foto && file_exists(storage_path('app/public/' . $user->siswa->foto))) {
                unlink(storage_path('app/public/' . $user->siswa->foto));
            }

            $avatar = $request->file('avatar');
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = $avatar->store('avatars', 'public');

            $user->siswa->update(['foto' => $avatarPath]);
            
            \Log::info('Avatar uploaded for siswa', ['path' => $avatarPath]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil diupload!');
        }
        elseif ($user->role === 'admin') {

            if ($user->avatar && file_exists(storage_path('app/public/' . $user->avatar))) {
                unlink(storage_path('app/public/' . $user->avatar));
            }

            $avatar = $request->file('avatar');
            $avatarName = 'avatar_' . $user->id . '_' . time() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = $avatar->store('avatars', 'public');

            $user->update(['avatar' => $avatarPath]);
            
            \Log::info('Avatar uploaded for admin', ['path' => $avatarPath, 'user_id' => $user->id]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil diupload!');
        }
        
        \Log::error('Upload avatar failed - role not supported', ['role' => $user->role]);
        
        return redirect()->route('profile.edit')
            ->with('error', 'Gagal upload avatar. Role tidak didukung.');
    }

    public function removeAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->role === 'guru' && $user->guru) {

            if ($user->guru->foto && file_exists(storage_path('app/public/' . $user->guru->foto))) {
                unlink(storage_path('app/public/' . $user->guru->foto));
            }

            $user->guru->update(['foto' => null]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil dihapus!');
        }
        elseif ($user->role === 'siswa' && $user->siswa) {

            if ($user->siswa->foto && file_exists(storage_path('app/public/' . $user->siswa->foto))) {
                unlink(storage_path('app/public/' . $user->siswa->foto));
            }

            $user->siswa->update(['foto' => null]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil dihapus!');
        }
        elseif ($user->role === 'admin') {

            if ($user->avatar && file_exists(storage_path('app/public/' . $user->avatar))) {
                unlink(storage_path('app/public/' . $user->avatar));
            }

            $user->update(['avatar' => null]);
            
            return redirect()->route('profile.edit')
                ->with('success', 'Foto profil berhasil dihapus!');
        }
        
        return redirect()->route('profile.edit')
            ->with('error', 'Gagal hapus avatar. Role tidak didukung.');
    }

    public function uploadBanner(Request $request): RedirectResponse
    {
        $request->validate([
            'banner' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB max
        ]);

        $user = $request->user();

        if ($user->banner && file_exists(storage_path('app/public/' . $user->banner))) {
            unlink(storage_path('app/public/' . $user->banner));
        }

        $banner = $request->file('banner');
        $bannerName = 'banner_' . $user->id . '_' . time() . '.' . $banner->getClientOriginalExtension();
        $bannerPath = $banner->store('banners', 'public');

        $user->update(['banner' => $bannerPath]);
        
        return redirect()->route('profile.edit')
            ->with('success', 'Banner profil berhasil diupload!');
    }

    public function removeBanner(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->banner && file_exists(storage_path('app/public/' . $user->banner))) {
            unlink(storage_path('app/public/' . $user->banner));
        }

        $user->update(['banner' => null]);
        
        return redirect()->route('profile.edit')
            ->with('success', 'Banner profil berhasil dihapus!');
    }
}
