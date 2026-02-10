<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class GuruSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('gurus')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $gurus = [
            [
                'nip' => '198003012001011001',
                'nama' => 'Dr. Bambang Sutrisno, M.Pd.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1980-03-01',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'telepon' => '081234567890',
                'email' => 'bambang.sutrisno@sekolah.dev', 
                'gelar' => 'S.Pd., M.Pd.',
                'bidang_studi' => 'Matematika',
                'status' => 'aktif',
                'tanggal_bergabung' => '2001-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198504152002031002',
                'nama' => 'Dra. Siti Aisyah, M.Pd.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1985-04-15',
                'alamat' => 'Jl. Sudirman No. 456, Jakarta',
                'telepon' => '082345678901',
                'email' => 'siti.aisyah@sekolah.dev', 
                'gelar' => 'S.Pd., M.Pd.',
                'bidang_studi' => 'Bahasa Indonesia',
                'status' => 'aktif',
                'tanggal_bergabung' => '2002-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '197801011998031003',
                'nama' => 'Prof. Dr. Ahmad Hidayat, M.Sc.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1978-01-01',
                'alamat' => 'Jl. Gatot Subroto No. 789, Jakarta',
                'telepon' => '083456789012',
                'email' => 'ahmad.hidayat@sekolah.dev', 
                'gelar' => 'S.Sc., M.Sc.',
                'bidang_studi' => 'Fisika',
                'status' => 'aktif',
                'tanggal_bergabung' => '1998-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198206012003041004',
                'nama' => 'Drs. Budi Santoso, M.Pd.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1982-06-01',
                'alamat' => 'Jl. Thamrin No. 321, Jakarta',
                'telepon' => '084567890123',
                'email' => 'budi.santoso@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'Kimia',
                'status' => 'aktif',
                'tanggal_bergabung' => '2003-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198709122004051005',
                'nama' => 'Sri Rahayu, S.Pd.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1987-09-12',
                'alamat' => 'Jl. Rasuna Said No. 654, Jakarta',
                'telepon' => '085678901234',
                'email' => 'sri.rahayu@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'Biologi',
                'status' => 'aktif',
                'tanggal_bergabung' => '2004-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198310152005061006',
                'nama' => 'Drs. Joko Widodo, M.Pd.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1983-10-15',
                'alamat' => 'Jl. MH Thamrin No. 987, Jakarta',
                'telepon' => '086789012345',
                'email' => 'joko.widodo@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'Sejarah',
                'status' => 'aktif',
                'tanggal_bergabung' => '2005-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198812202006071007',
                'nama' => 'Linda Sari, S.Pd.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1988-12-20',
                'alamat' => 'Jl. Sudirman No. 159, Jakarta',
                'telepon' => '087890123456',
                'email' => 'linda.sari@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'Geografi',
                'status' => 'aktif',
                'tanggal_bergabung' => '2006-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198403252007081008',
                'nama' => 'Drs. Hendra Gunawan, M.T.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1984-03-25',
                'alamat' => 'Jl. Gatot Subroto No. 753, Jakarta',
                'telepon' => '088901234567',
                'email' => 'hendra.gunawan@sekolah.dev', 
                'gelar' => 'S.T., M.T.',
                'bidang_studi' => 'Teknologi Informasi',
                'status' => 'aktif',
                'tanggal_bergabung' => '2007-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198708302006012009',
                'nama' => 'Rina Melati, S.Pd.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1987-08-30',
                'alamat' => 'Jl. Hayam Wuruk No. 23, Jakarta',
                'telepon' => '085678901234',
                'email' => 'rina.melati@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'Seni Budaya',
                'status' => 'aktif',
                'tanggal_bergabung' => '2006-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '199210152012022010',
                'nama' => 'Arief Rahman, S.Pd.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1992-10-15',
                'alamat' => 'Jl. Kebon Sirih No. 45, Jakarta',
                'telepon' => '082012345678',
                'email' => 'arief.rahman@sekolah.dev', 
                'gelar' => 'S.Pd.',
                'bidang_studi' => 'PJOK',
                'status' => 'aktif',
                'tanggal_bergabung' => '2012-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '199012152005021004',
                'nama' => 'Dra. Ratna Dewi, S.Pd., M.Pd.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1990-12-15',
                'alamat' => 'Jl. Pahlawan No. 789, Jakarta',
                'telepon' => '089012345678',
                'email' => 'ratna.dewi@sekolah.dev', 
                'gelar' => 'S.Pd., M.Pd.',
                'bidang_studi' => 'Bahasa Inggris',
                'status' => 'aktif',
                'tanggal_bergabung' => '2005-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '198810202008031005',
                'nama' => 'Dr. Ahmad Fadli, S.E., M.M.',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1988-10-20',
                'alamat' => 'Jl. Gatot Subroto No. 234, Jakarta',
                'telepon' => '090123456789',
                'email' => 'ahmad.fadli@sekolah.dev', 
                'gelar' => 'S.E., M.M.',
                'bidang_studi' => 'Ekonomi',
                'status' => 'aktif',
                'tanggal_bergabung' => '2008-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nip' => '199205252010041006',
                'nama' => 'Dr. Susanti Rini, M.Si.',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1992-05-25',
                'alamat' => 'Jl. Sudirman No. 567, Jakarta',
                'telepon' => '091234567890',
                'email' => 'susanti.rini@sekolah.dev', 
                'gelar' => 'M.Si.',
                'bidang_studi' => 'Sosiologi',
                'status' => 'aktif',
                'tanggal_bergabung' => '2010-07-01',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        foreach ($gurus as $guruData) {

            $guru = DB::table('gurus')->insertGetId($guruData);

            $user = User::create([
                'name' => $this->extractName($guruData['nama']),
                'email' => $guruData['email'],
                'password' => Hash::make('password123'), // Default password
                'role' => 'guru',
                'status' => true,
            ]);

            DB::table('gurus')->where('id', $guru)->update(['user_id' => $user->id]);
        }
    }

    private function extractName($fullName)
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