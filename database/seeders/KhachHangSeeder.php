<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KhachHangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('khach_hang')->insert([
            ['Ten_TK' => 'khachhang1', 'Ten' => 'Hoàng Minh Tuấn', 'Email' => 'hmt@example.com', 'SDT' => '0945678901'],
            ['Ten_TK' => 'khachhang2', 'Ten' => 'Võ Thị Lan', 'Email' => 'vtl@example.com', 'SDT' => '0956789012'],
            ['Ten_TK' => 'khachhang3', 'Ten' => 'Đỗ Văn Nam', 'Email' => 'dvn@example.com', 'SDT' => '0967890123'],
        ]);
    }
}
