<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SanPhamSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <= 100; $i++) {
            $data[] = [
                'maSP' => 'SP' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'tenSP' => 'San Pham ' . $i,
                'maDanhMuc' => 'DM' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        DB::table('sanpham')->insert($data);
    }
}
