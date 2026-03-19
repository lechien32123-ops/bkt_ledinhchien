<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DanhMucSeeder extends Seeder
{
    public function run(): void
    {
        $data = [];

        for ($i = 1; $i <= 100; $i++) {
            $data[] = [
                'maDanhMuc' => 'DM' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'tenDanhMuc' => 'Danh Muc ' . $i,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        DB::table('danhmuc')->insert($data);
    }
}