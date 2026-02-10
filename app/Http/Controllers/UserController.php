<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    public function index(Request $request)
    {

        $query = User::distinct()
                      ->with(['guru', 'siswa']);

        if ($request->filled('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('guru', function($subQuery) use ($search) {
                      $subQuery->where('nama', 'like', "%{$search}%")
                               ->orWhere('nip', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && !empty($request->status)) {
            $status = $request->status === '1' ? 1 : 0;
            $query->where('status', $status);
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        $users->getCollection()->transform(function ($user) {
            if ($user->role === 'guru' && !$user->guru) {

                $existingGuru = Guru::where(function($q) use ($user) {
                    $q->where('nama', $user->name)
                      ->orWhere('email', $user->email);
                })->whereNull('user_id')->first();
                
                if ($existingGuru) {

                    $existingGuru->update(['user_id' => $user->id]);
                    $user->setRelation('guru', $existingGuru);
                } else {

                    $newGuru = Guru::create([
                        'user_id' => $user->id,
                        'nama' => $user->name,
                        'email' => $user->email,
                        'jenis_kelamin' => 'L',
                        'status' => $user->status ? 'aktif' : 'nonaktif',
                        'tanggal_bergabung' => $user->created_at,
                        'tanggal_lahir' => '2000-01-01', // Default value for tanggal_lahir
                        'alamat' => '-', // Default value for alamat
                        'telepon' => '-', // Default value for telepon
                        'gelar' => '-', // Default value for gelar
                        'bidang_studi' => '-', // Default value for bidang_studi
                        'nip' => '-', // Default value for NIP
                    ]);
                    $user->setRelation('guru', $newGuru);
                }
            }
            return $user;
        });

        $roles = User::distinct()->pluck('role');
        
        return view('users.index', compact('users', 'roles'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users|max:255',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,guru',
            'status' => 'required|boolean',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // 2MB max
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        if ($user->role === 'guru') {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $fotoPath = $file->storeAs('guru', $fileName, 'public');
            }

            $guru = Guru::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'email' => $user->email,
                'jenis_kelamin' => 'L', // Default value
                'status' => $user->status ? 'aktif' : 'nonaktif',
                'tanggal_bergabung' => now(),
                'tanggal_lahir' => '2000-01-01', // Default value for tanggal_lahir
                'alamat' => '-', // Default value for alamat
                'telepon' => '-', // Default value for telepon
                'gelar' => '-', // Default value for gelar
                'bidang_studi' => '-', // Default value for bidang_studi
                'foto' => $fotoPath,
                'nip' => '-', // Default value for NIP
            ]);

            $user->refresh();
            $user->load('guru');
        }

        if ($user->role === 'admin') {
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $logoPath = $file->storeAs('logos', $fileName, 'public');
            }

            if ($logoPath) {
                $user->update(['avatar' => $logoPath]);
            }
        }

        return redirect()->route('users.index')->with('success', 'Akun berhasil ditambahkan.');
    }

    public function show(User $user)
    {

        if ($user->role === 'guru') {
            $user->loadMissing('guru');
        }
        
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {

        if ($user->role === 'guru') {
            $user->loadMissing('guru');
        }
        
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,guru',
            'status' => 'required|boolean',
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed',
            ]);
            $validated['password'] = Hash::make($request->password);
        }

        $roleChanged = $user->role !== $validated['role'];
        $oldRole = $user->role;
        $newRole = $validated['role'];

        $user->update($validated);

        if ($roleChanged) {

            if ($oldRole === 'guru' && $newRole === 'admin') {
                if ($user->guru) {

                    $guruData = [
                        'nip' => $user->guru->nip,
                        'jenis_kelamin' => $user->guru->jenis_kelamin,
                        'tanggal_lahir' => $user->guru->tanggal_lahir,
                        'alamat' => $user->guru->alamat,
                        'telepon' => $user->guru->telepon,
                        'gelar' => $user->guru->gelar,
                        'bidang_studi' => $user->guru->bidang_studi,
                        'tanggal_bergabung' => $user->guru->tanggal_bergabung,
                        'foto' => $user->guru->foto,
                        'status_guru' => $user->guru->status
                    ];

                    $user->update(['guru_backup' => $guruData]);

                    $user->guru->delete();
                }
            }

            elseif ($oldRole === 'admin' && $newRole === 'guru') {
                $guruData = [];

                if ($user->guru_backup) {
                    $guruData = $user->guru_backup;
                }

                Guru::create([
                    'user_id' => $user->id,
                    'nama' => $user->name,
                    'email' => $user->email,
                    'jenis_kelamin' => $guruData['jenis_kelamin'] ?? 'L',
                    'status' => $guruData['status_guru'] ?? ($user->status ? 'aktif' : 'nonaktif'),
                    'tanggal_bergabung' => $guruData['tanggal_bergabung'] ?? now(),
                    'tanggal_lahir' => $guruData['tanggal_lahir'] ?? '2000-01-01',
                    'alamat' => $guruData['alamat'] ?? '-',
                    'telepon' => $guruData['telepon'] ?? '-',
                    'gelar' => $guruData['gelar'] ?? '-',
                    'bidang_studi' => $guruData['bidang_studi'] ?? '-',
                    'nip' => $guruData['nip'] ?? '-',
                    'foto' => $guruData['foto'] ?? null,
                ]);

                $user->update(['guru_backup' => null]);
            }
        }

        elseif ($user->role === 'guru') {
            $guru = $user->guru ?: new Guru();
            $guru->user_id = $user->id;
            $guru->nama = $user->name;
            $guru->email = $user->email;
            $guru->status = $user->status ? 'aktif' : 'nonaktif';
            $guru->save();
        }

        $user->refresh();
        $user->loadMissing('guru');

        return redirect()->route('users.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {

        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->role === 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Akun admin tidak dapat dihapus. Akun admin dilindungi dari penghapusan.');
        }

        if (Auth::user()->role !== 'admin' && $user->role === 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Hanya admin yang dapat mengelola akun admin.');
        }

        if ($user->role === 'guru' && $user->guru) {

            if ($user->guru->foto) {
                Storage::disk('public')->delete($user->guru->foto);
            }

            if ($user->guru->kelas) {
                $user->guru->kelas->updateJumlahSiswa();
            }
            
            $user->guru->delete();
        }
        
        $user->delete();
        
        return redirect()->route('users.index')->with('success', 'Akun berhasil dihapus.');
    }

    public function showResetPasswordForm(User $user)
    {
        return view('users.reset-password', compact('user'));
    }

    public function resetPassword(Request $request, User $user)
    {

        $defaultPassword = 'password123';
        $user->update([
            'password' => Hash::make($defaultPassword)
        ]);

        \Log::info('Password reset to default for user', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'reset_by' => Auth::user()->name
        ]);

        return redirect()->route('users.show', $user)
            ->with('success', "Password berhasil direset ke default: {$defaultPassword}");
    }

    public function toggleStatus(User $user)
    {

        if ($user->id === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Tidak dapat mengubah status akun yang sedang digunakan.');
        }

        if ($user->role === 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Akun admin tidak dapat diblokir. Akun admin dilindungi dari pemblokiran status.');
        }

        if (Auth::user()->role !== 'admin' && $user->role === 'admin') {
            return redirect()->route('users.index')
                ->with('error', 'Hanya admin yang dapat mengelola status akun admin.');
        }

        $user->update([
            'status' => !$user->status
        ]);

        $status = $user->status ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('users.index')
            ->with('success', "Akun berhasil {$status}.");
    }

    public function profile()
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            $user->load('guru');
        } elseif ($user->role === 'siswa') {
            $user->load('siswa.kelas');
        }
        
        return view('users.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        if ($request->filled('current_password')) {
            $request->validate([
                'current_password' => 'required',
                'password' => 'required|min:6|confirmed',
            ]);
            
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini salah.']);
            }
            
            $validated['password'] = Hash::make($request->password);
        }

        $user->update($validated);

        return redirect()->route('users.profile')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
