<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
           DB::table('produks')->insert([
            'nama_produk' => 'jeruk',
            'ukuran' => '12',
            'warna' => 'hijau',
            'stok' => '2000',
            'diskon' => '20%',
        ]);
    }
}
