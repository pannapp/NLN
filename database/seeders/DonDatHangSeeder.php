<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonDatHangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $khachHangIds = DB::table('khach_hang')->pluck('id')->toArray();
        
        // Lấy ID của từng trạng thái theo tên
        $choId = DB::table('trang_thai')->where('Ten', 'Chờ')->value('id');
        $dangGiaoId = DB::table('trang_thai')->where('Ten', 'Đang Giao')->value('id');
        $thanhCongId = DB::table('trang_thai')->where('Ten', 'Thành công')->value('id');
        $huyId = DB::table('trang_thai')->where('Ten', 'Hủy')->value('id');

        if (empty($khachHangIds) || !$choId) {
            $this->command->error('Không có dữ liệu khách hàng hoặc trạng thái. Vui lòng tạo trước.');
            return;
        }

        $donDatHang = [
            // Đơn hàng chờ xử lý
            [
                'KH_id' => $khachHangIds[0],
                'TT_id' => $choId,
                'NgayDat' => '2024-12-05',
                'NgayGiao' => null,
                'DatCoc' => 500000,
                'TongTien' => 2500000,
                'DiaChi' => '123 Nguyễn Huệ, Quận 1',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $choId,
                'NgayDat' => '2024-12-06',
                'NgayGiao' => null,
                'DatCoc' => 300000,
                'TongTien' => 1800000,
                'DiaChi' => '456 Lê Lợi, Quận 3',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $choId,
                'NgayDat' => '2024-12-07',
                'NgayGiao' => null,
                'DatCoc' => 400000,
                'TongTien' => 3200000,
                'DiaChi' => '789 Trần Hưng Đạo, Quận 5',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            // Đơn hàng đang giao
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $dangGiaoId,
                'NgayDat' => '2024-12-03',
                'NgayGiao' => '2024-12-10',
                'DatCoc' => 0,
                'TongTien' => 1500000,
                'DiaChi' => '321 Võ Văn Tần, Quận 3',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $dangGiaoId,
                'NgayDat' => '2024-12-04',
                'NgayGiao' => '2024-12-11',
                'DatCoc' => 600000,
                'TongTien' => 4200000,
                'DiaChi' => '555 Pasteur, Quận 1',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            // Đơn hàng thành công
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $thanhCongId,
                'NgayDat' => '2024-11-28',
                'NgayGiao' => '2024-12-05',
                'DatCoc' => 200000,
                'TongTien' => 950000,
                'DiaChi' => '88 Điện Biên Phủ, Quận Bình Thạnh',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $thanhCongId,
                'NgayDat' => '2024-11-25',
                'NgayGiao' => '2024-12-02',
                'DatCoc' => 500000,
                'TongTien' => 2800000,
                'DiaChi' => '99 Cách Mạng Tháng 8, Quận 10',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $thanhCongId,
                'NgayDat' => '2024-11-20',
                'NgayGiao' => '2024-11-27',
                'DatCoc' => 350000,
                'TongTien' => 2100000,
                'DiaChi' => '222 Hai Bà Trưng, Quận 1',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            // Đơn hàng bị hủy
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $huyId,
                'NgayDat' => '2024-11-15',
                'NgayGiao' => null,
                'DatCoc' => 450000,
                'TongTien' => 3500000,
                'DiaChi' => '111 Nam Kỳ Khởi Nghĩa, Quận 3',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
            [
                'KH_id' => $khachHangIds[array_rand($khachHangIds)],
                'TT_id' => $huyId,
                'NgayDat' => '2024-11-10',
                'NgayGiao' => null,
                'DatCoc' => 0,
                'TongTien' => 1200000,
                'DiaChi' => '444 Lý Thường Kiệt, Quận 11',
                'TinhThanh' => 'Hồ Chí Minh',
            ],
        ];

        foreach ($donDatHang as $don) {
            DB::table('don_dat_hang')->insert($don);
        }

        $this->command->info('Đã tạo ' . count($donDatHang) . ' đơn đặt hàng mẫu.');
    }
}
