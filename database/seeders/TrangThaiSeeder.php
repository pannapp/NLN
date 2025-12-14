<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrangThaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa dữ liệu cũ (vô hiệu hóa foreign key check tạm thời)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('trang_thai')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        // Thêm trạng thái mới cho đơn hàng
        DB::table('trang_thai')->insert([
            ['Ten' => 'Chờ'],
            ['Ten' => 'Đang Giao'],
            ['Ten' => 'Thành công'],
            ['Ten' => 'Hủy'],
        ]);
    }
}
