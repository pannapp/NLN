<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            VaiTroSeeder::class,
            TaiKhoanSeeder::class,
            DonViTinhSeeder::class,
            LoaiNongSanSeeder::class,
            NongSanSeeder::class,
            NhanVienSeeder::class,
            NongDanSeeder::class,
            KhachHangSeeder::class,
            TrangThaiSeeder::class,
            KhoSeeder::class,
            InitialDataSeeder::class, // Thêm đơn giá, nhật ký, phiếu nhập
            LoHangSeeder::class,
            DonDatHangSeeder::class,
            ChiTietDHSeeder::class,
            PhieuXuatSeeder::class,
            ChiTietPXSeeder::class,
        ]);
    }
}
