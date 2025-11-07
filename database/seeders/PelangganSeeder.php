<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          DB::table('pelanggans')->insert([
            'nama_pelanggan' => 'Elvan',
            'alamat' => 'margahayu',
            'no_tlp' => '082121212',
            'email' => 'elvanmarhas@gmail.com',
        ]);
    }
}
