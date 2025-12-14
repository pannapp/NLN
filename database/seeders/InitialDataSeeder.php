<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InitialDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy danh sách nông sản
        $nongSan = DB::table('nong_san')->get();
        
        // Thêm đơn giá cho các nông sản
        $now = Carbon::now();
        
        // Tạo bản ghi ngày hiện tại
        DB::table('ngay')->insertOrIgnore([
            'Ngay' => $now
        ]);
        
        foreach ($nongSan as $ns) {
            // Giá ngẫu nhiên từ 20,000 - 50,000 VNĐ/kg cho giá thu mua
            $giaThuMua = rand(20000, 50000);
            // Giá bán cao hơn 20-30%
            $giaBan = $giaThuMua * (1 + rand(20, 30) / 100);
            
            DB::table('don_gia')->insertOrIgnore([
                'Ngay' => $now,
                'NS_id' => $ns->id,
                'DonGiaThuMua' => $giaThuMua,
                'DonGiaBan' => round($giaBan, 2)
            ]);
        }
        
        // Lấy danh sách nông dân
        $nongDan = DB::table('nong_dan')->get();
        
        // Thêm 1 nhật ký cho mỗi nông dân
        foreach ($nongDan as $nd) {
            // Chọn ngẫu nhiên 1 nông sản
            $randomNS = $nongSan->random();
            
            $ngayBatDau = Carbon::now()->subDays(rand(60, 120));
            $ngayThuHoach = Carbon::now()->subDays(rand(1, 30));
            $soLuongThucTe = rand(500, 2000); // 500-2000 kg
            
            $nhatKyId = DB::table('nhat_ky_nong_san')->insertGetId([
                'ND_id' => $nd->id,
                'NS_id' => $randomNS->id,
                'NgayBatDau' => $ngayBatDau,
                'NgayThuHoach' => $ngayThuHoach,
                'UocLuongSoLuong' => $soLuongThucTe + rand(-100, 100),
                'SoLuongThucTe' => $soLuongThucTe,
                'DienTichThuHoach' => rand(10, 50) / 10, // 1-5 ha
                'GhiChu' => 'Mùa vụ ' . $ngayBatDau->format('Y')
            ]);
            
            // Lấy kho đầu tiên
            $kho = DB::table('kho')->first();
            
            if ($kho) {
                // Tạo phiếu nhập cho nhật ký này
                $soLuongTraVe = rand(50, 200); // Số lượng trả về thấp hơn
                $donGia = DB::table('don_gia')
                    ->where('NS_id', $randomNS->id)
                    ->where('Ngay', $now)
                    ->value('DonGiaThuMua');
                
                DB::table('phieu_nhap')->insert([
                    'K_id' => $kho->id,
                    'NKNS_id' => $nhatKyId,
                    'Ngay' => $ngayThuHoach->addDays(rand(1, 3)),
                    'TrangThai' => 'Đã nhập',
                    'SoLuong' => $soLuongThucTe,
                    'DonGia' => $donGia ?? 30000,
                    'SoLuongTraVe' => $soLuongTraVe
                ]);
            }
        }
    }
}
