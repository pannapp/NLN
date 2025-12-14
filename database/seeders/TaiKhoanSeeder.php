<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TaiKhoanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tai_khoan')->insert([
            ['Ten' => 'admin', 'VT_id' => 1, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'nhanvien01', 'VT_id' => 2, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'nongdan1', 'VT_id' => 3, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'nongdan2', 'VT_id' => 3, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'nongdan3', 'VT_id' => 3, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'khachhang1', 'VT_id' => 4, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'khachhang2', 'VT_id' => 4, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
            ['Ten' => 'khachhang3', 'VT_id' => 4, 'MatKhau' => Hash::make('123456'), 'Anh' => null],
        ]);
    }
}
