<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NongDanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nong_dan')->insert([
            ['Ten_TK' => 'nongdan1', 'Ten' => 'Trần Văn Bình', 'NgaySinh' => '1980-03-20', 'DiaChi' => 'Long An', 'SDT' => '0912345678', 'Email' => 'tvb@example.com'],
            ['Ten_TK' => 'nongdan2', 'Ten' => 'Lê Thị Cúc', 'NgaySinh' => '1985-07-10', 'DiaChi' => 'Tiền Giang', 'SDT' => '0923456789', 'Email' => 'ltc@example.com'],
            ['Ten_TK' => 'nongdan3', 'Ten' => 'Phạm Văn Dũng', 'NgaySinh' => '1978-12-05', 'DiaChi' => 'Đồng Tháp', 'SDT' => '0934567890', 'Email' => 'pvd@example.com'],
        ]);
    }
}
