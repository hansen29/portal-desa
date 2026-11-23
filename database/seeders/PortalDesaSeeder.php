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

class PortalDesaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        // 1. Roles Spatie & 3 Akun Demo (admin, staff, warga)
        foreach (['admin', 'staff', 'warga'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@desa.id'],
            ['name' => 'Admin Desa', 'password' => Hash::make('password')]
        );
        $admin->syncRoles(['admin']);

        $staff = User::updateOrCreate(
            ['email' => 'staff@desa.id'],
            ['name' => 'Staff Desa', 'password' => Hash::make('password')]
        );
        $staff->syncRoles(['staff']);

        $wargaUser = User::updateOrCreate(
            ['email' => 'warga@desa.id'],
            ['name' => 'Warga Desa', 'password' => Hash::make('password')]
        );
        $wargaUser->syncRoles(['warga']);

        // 2. 80 Data Contoh Penduduk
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

        // 3. Data Contoh Surat
        for ($i = 1; $i <= 10; $i++) {
            $p = $penduduks->random();
            Surat::create([
                'penduduk_id' => $p->id,
                'nomor_surat' => '470/' . str_pad((string) $i, 3, '0', STR_PAD_LEFT) . '/DS/2026',
                'jenis_surat' => $faker->randomElement(['Surat Keterangan Domisili', 'Surat Keterangan Tidak Mampu', 'Surat Pengantar SKCK']),
                'keperluan'   => $faker->sentence(8),
                'status'      => $faker->randomElement(['Diproses', 'Selesai']),
            ]);
        }

        // 4. Data Contoh Pengaduan
        for ($i = 1; $i <= 10; $i++) {
            $p = $penduduks->random();
            Pengaduan::create([
                'penduduk_id'   => $p->id,
                'judul'         => 'Pengaduan #' . $i . ' - ' . $faker->words(3, true),
                'isi_pengaduan' => $faker->paragraph(2),
                'status'        => $faker->randomElement(['Menunggu', 'Ditindaklanjuti', 'Selesai']),
            ]);
        }

        // 5. Data Contoh Berita
        for ($i = 1; $i <= 6; $i++) {
            $judul = 'Berita Desa #' . $i . ': ' . $faker->sentence(4);
            Berita::create([
                'user_id'      => $admin->id,
                'judul'        => $judul,
                'slug'         => Str::slug($judul) . '-' . $i,
                'konten'       => $faker->paragraphs(3, true),
                'published_at' => now()->subDays(7 - $i),
            ]);
        }
    }
}