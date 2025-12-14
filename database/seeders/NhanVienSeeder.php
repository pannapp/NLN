<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NhanVienSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nhan_vien')->insert([
            ['Ten_TK' => 'nhanvien01', 'Ten' => 'Nguyễn Văn An', 'CCCD' => '001234567890', 'NgaySinh' => '1990-05-15', 'SDT' => '0901234567', 'Email' => 'nva@example.com', 'DiaChi' => 'TP.HCM'],
        ]);
    }
}
