<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::insert([
            [
                'Kode_Barang' => 1,
                'Nama_Barang' => 'mobil',
                'Harga_Barang' => 70000000,
            ],
            [
                'Kode_Barang' => 2,
                'Nama_Barang' => 'laptop',
                'Harga_Barang' => 35000000,
            ],
            [
                'Kode_Barang' => 3,
                'Nama_Barang' => 'handphone',
                'Harga_Barang' => 25000000,
            ],
        ]);
    }
}
