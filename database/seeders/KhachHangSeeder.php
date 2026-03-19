<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <= 100; $i++) {
            $data[] = [
                'maKH' => 'KH' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'tenKH' => 'Khach Hang ' . $i,
                'email' => 'khach' . $i . '@gmail.com',
                'diaChi' => 'Dia chi ' . $i,
                'SDT' => '09' . rand(10000000, 99999999),
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        DB::table('khachHang')->insert($data);
    }
}
