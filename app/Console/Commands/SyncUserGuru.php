<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Guru;

class SyncUserGuru extends Command
{
    
    protected $signature = 'sync:user-guru';

    protected $description = 'Sinkronkan user_id di tabel gurus berdasarkan nama atau email';

    public function handle()
    {
        $this->info('🔧 Memulai sinkronisasi User-Guru...');
        
        $gurus = Guru::whereNull('user_id')->get();
        $updated = 0;
        
        foreach ($gurus as $guru) {

            $user = User::where('email', $guru->email)
                ->where('role', 'guru')
                ->first();

            if (!$user) {
                $cleanGuruName = $this->cleanName($guru->nama);
                
                $user = User::where('role', 'guru')
                    ->where(function($query) use ($cleanGuruName, $guru) {
                        $query->where('name', $cleanGuruName)
                              ->orWhere('name', 'like', '%' . $cleanGuruName . '%')
                              ->orWhere('name', 'like', '%' . $guru->nama . '%');
                    })
                    ->first();
            }
            
            if ($user) {
                $guru->user_id = $user->id;
                $guru->save();
                
                $this->info("✅ Guru '{$guru->nama}' dihubungkan dengan User '{$user->name}' (ID: {$user->id})");
                $updated++;
            } else {
                $this->warn("⚠️  Tidak ada user yang cocok untuk Guru '{$guru->nama}' (Email: {$guru->email})");
            }
        }
        
        $this->info("🎉 Sinkronisasi selesai! {$updated} guru berhasil dihubungkan.");
        
        return 0;
    }
    
    private function cleanName($fullName)
    {

        $name = $fullName;
        $titles = ['Dr.', 'Dra.', 'Drs.', 'Prof.', 'H.', 'S.H.', 'M.H.', 'M.Pd.', 'M.Sc.', 'M.T.', 'S.Pd.', 'S.T.', 'S.Kom.', 'S.H.', 'M.M.'];
        
        foreach ($titles as $title) {
            $name = str_replace($title, '', $name);
        }

        $name = trim(str_replace(',', '', $name));

        if (str_contains($name, 'Ratna Dewi')) {
            return 'Ratna';
        }
        
        return $name;
    }
}
