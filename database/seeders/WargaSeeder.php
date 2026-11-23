<?php

namespace Database\Seeders;

use App\Models\Laporan;
use App\Models\Warga;
use Illuminate\Database\Seeder;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = fake('id_ID');

        for ($i = 1; $i <= 5; $i++) {
            $warga = Warga::create([
                'nik'    => $faker->unique()->numerify('3204##########000' . $i),
                'nama'   => $faker->name(),
                'alamat' => $faker->address(),
                'no_hp'  => $faker->phoneNumber(),
            ]);

            Laporan::create([
                'warga_id'    => $warga->id,
                'judul'       => 'Laporan Warga #' . $i,
                'isi_laporan' => $faker->sentence(12),
                'status'      => 'Menunggu',
            ]);
        }
    }
}