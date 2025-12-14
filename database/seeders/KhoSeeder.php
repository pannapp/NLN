<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('kho')->insert([
            ['Ten' => 'Kho tổng', 'DiaChi' => '123 Đường ABC, TP.HCM', 'MoTa' => 'Kho chính của công ty', 'TrangThai' => 'Hoạt động'],
        ]);
    }
}
