<?php
namespace Database\Seeders;
use App\Models\About;
use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'Zahwa@gmail.com'], [
            'name' => 'Admin PPLG SMKN 4', 'password' => 'password123', 'is_admin' => true,
        ]);
        $gurus = [
            ['nip'=>'198501012010011001','nama'=>'Budi Santoso, S.Kom.','mata_pelajaran'=>'Pemrograman Web','jabatan'=>'Guru Produktif PPLG'],
            ['nip'=>'198804122014022002','nama'=>'Siti Rahmawati, M.Kom.','mata_pelajaran'=>'Basis Data','jabatan'=>'Guru Produktif PPLG'],
            ['nip'=>'199109202019031003','nama'=>'Rizky Pratama, S.T.','mata_pelajaran'=>'Pemrograman Perangkat Bergerak','jabatan'=>'Guru Produktif PPLG'],
        ];
        foreach ($gurus as $guru) Guru::updateOrCreate(['nip'=>$guru['nip']], $guru);
        About::firstOrCreate(['id'=>1], [
            'judul'=>'Profil Pembuat', 'nama_pembuat'=>'Zahwa Napisah', 'kelas_jurusan'=>'XI PPLG 3',
            'deskripsi'=>'Saya adalah seorang siswa kelas XI PPLG 3 yang memiliki minat dalam pengembangan web dan pengembangan antarmuka.',
            'email'=>'ww4726033@gmail.com', 'telepon'=>'+6287737425518', 'alamat'=>'Kp. Suka Sukur',
        ]);
    }
}
