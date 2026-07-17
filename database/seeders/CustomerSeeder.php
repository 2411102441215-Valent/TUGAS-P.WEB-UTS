<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('customers')->insert([
            [
                'name'       => 'Budi Antono',
                'email'      => 'budi.Antono@gmail.com',
                'phone'      => '081234567890',
                'address'    => 'Jl. Merdeka No.1, Samarinda Utara',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Siti Srayu',
                'email'      => 'siti.srayu@gmail.com',
                'phone'      => '082345678901',
                'address'    => 'Jl. Sudirman No.5, Samarinda Kota',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Andi Wijaya',
                'email'      => 'andi.wijaya@gmail.com',
                'phone'      => '083456789012',
                'address'    => 'Jl. Diponegoro No.10, Samarinda Ilir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Dewi Lestari',
                'email'      => 'dewi.lestari@gmail.com',
                'phone'      => '084567890123',
                'address'    => 'Jl. Ahmad Yani No.3, Samarinda Seberang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Riko Pratama',
                'email'      => 'riko.pratama@gmail.com',
                'phone'      => '085678901234',
                'address'    => 'Jl. Antasari No.7, Loa Janan Ilir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Maya Rati',
                'email'      => 'maya.Rati@gmail.com',
                'phone'      => '086789012345',
                'address'    => 'Jl. P. Suryanata No.12, Samarinda Ulu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Hendra Gunawan',
                'email'      => 'hendra.gunawan@gmail.com',
                'phone'      => '087890123456',
                'address'    => 'Jl. KH. Wahid Hasyim No.8, Sungai Kunjang',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Fitri Handayani',
                'email'      => 'fitri.handayani@gmail.com',
                'phone'      => '088901234567',
                'address'    => 'Jl. Pattimura No.4, Palaran',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Agus Setyan',
                'email'      => 'agus.setyan@gmail.com',
                'phone'      => '089012345678',
                'address'    => 'Jl. Lambung Mangkurat No.6, Samarinda',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name'       => 'Rina Marlina',
                'email'      => 'rina.marlina@gmail.com',
                'phone'      => '081122334455',
                'address'    => 'Jl. RE. Martadinata No.9, Samarinda',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
