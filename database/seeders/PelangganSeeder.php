<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Pelanggan::insert([
            [
                'No_Pelanggan' => 2,
                'Nama_Pelanggan' => 'Clara lala',
                'Alamat' => 'jakarta',
            ],
            [
                'No_Pelanggan' => 3,
                'Nama_Pelanggan' => 'sheren',
                'Alamat' => 'pluit',
            ],
            [
                'No_Pelanggan' => 5,
                'Nama_Pelanggan' => 'nagadewa',
                'Alamat' => 'america',
            ],
        ]);
    }
}
