<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Penduduk;
use App\Models\Pengaduan;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        // 1. Role admin / staff / warga & 3 akun demo
        foreach (['admin', 'staff', 'warga'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // Password demo hanya untuk praktikum lokal
        $demoPassword = Hash::make('password123');

        $admin = User::updateOrCreate(
            ['email' => 'admin@desa.local'],
            [
                'name'     => 'Admin Desa',
                'password' => $demoPassword,
            ]
        );
        $admin->syncRoles(['admin']);

        $staff = User::updateOrCreate(
            ['email' => 'staff@desa.local'],
            [
                'name'     => 'Staff Desa',
                'password' => $demoPassword,
            ]
        );
        $staff->syncRoles(['staff']);

        $wargaUser = User::updateOrCreate(
            ['email' => 'warga@desa.local'],
            [
                'name'     => 'Warga Desa',
                'password' => $demoPassword,
            ]
        );
        $wargaUser->syncRoles(['warga']);

        // 2. 80 penduduk acak
        $penduduks = collect();
        for ($i = 1; $i <= 80; $i++) {
            $nik = '3204' . str_pad((string) $i, 12, '0', STR_PAD_LEFT);
            $penduduks->push(
                Penduduk::create([
                    'nik'           => $nik,
                    'nama'          => $faker->name(),
                    'jenis_kelamin' => $i % 2 === 0 ? 'P' : 'L',
                    'alamat'        => $faker->address(),
                    'no_hp'         => $faker->phoneNumber(),
                ])
            );
        }

        // 3. 3 berita
        $judulBerita = [
            'Musyawarah Perencanaan Pembangunan Desa Tahun 2026',
            'Jadwal Pelayanan Administrasi Kependudukan di Kantor Desa',
            'Gotong Royong Pembersihan Saluran Irigasi Warga',
        ];

        foreach ($judulBerita as $index => $judul) {
            Berita::create([
                'user_id'      => $admin->id,
                'judul'        => $judul,
                'slug'         => Str::slug($judul) . '-' . ($index + 1),
                'konten'       => $faker->paragraphs(3, true),
                'published_at' => now()->subDays(3 - $index),
            ]);
        }

        // 4. 2 pengajuan surat
        $jenisSuratList = [
            'Surat Keterangan Domisili',
            'Surat Keterangan Tidak Mampu',
        ];

        foreach ($jenisSuratList as $index => $jenisSurat) {
            $p = $penduduks->get($index) ?? $penduduks->first();
            Surat::create([
                'penduduk_id' => $p->id,
                'nomor_surat' => '470/' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT) . '/DS/2026',
                'jenis_surat' => $jenisSurat,
                'keperluan'   => $faker->sentence(7),
                'status'      => $index === 0 ? 'Diproses' : 'Selesai',
            ]);
        }

        // 5. 2 pengaduan
        $judulPengaduan = [
            'Lampu Penerangan Jalan Padam di RT 02',
            'Penumpukan Sampah di Dekat Pos Ronda',
        ];

        foreach ($judulPengaduan as $index => $judul) {
            $p = $penduduks->get($index + 2) ?? $penduduks->first();
            Pengaduan::create([
                'penduduk_id'   => $p->id,
                'judul'         => $judul,
                'isi_pengaduan' => $faker->paragraph(2),
                'status'        => $index === 0 ? 'Menunggu' : 'Ditindaklanjuti',
            ]);
        }
    }
}