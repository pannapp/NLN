<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Trigger khi INSERT lô hàng mới - cập nhật số lượng tồn nông sản
        DB::unprepared('
            CREATE TRIGGER after_lo_hang_insert 
            AFTER INSERT ON lo_hang
            FOR EACH ROW
            BEGIN
                DECLARE ns_id INT;
                
                -- Lấy NS_id từ phieu_nhap -> nhat_ky_nong_san
                SELECT nkns.NS_id INTO ns_id
                FROM phieu_nhap pn
                JOIN nhat_ky_nong_san nkns ON pn.NKNS_id = nkns.id
                WHERE pn.id = NEW.PN_id;
                
                -- Cập nhật SoLuongTon của nông sản
                UPDATE nong_san 
                SET SoLuongTon = SoLuongTon + NEW.SoLuong
                WHERE id = ns_id;
            END
        ');
        
        // Trigger khi UPDATE lô hàng - cập nhật số lượng tồn nông sản
        DB::unprepared('
            CREATE TRIGGER after_lo_hang_update 
            AFTER UPDATE ON lo_hang
            FOR EACH ROW
            BEGIN
                DECLARE ns_id INT;
                DECLARE so_luong_chenh_lech INT;
                
                -- Tính chênh lệch số lượng
                SET so_luong_chenh_lech = NEW.SoLuong - OLD.SoLuong;
                
                -- Lấy NS_id từ phieu_nhap -> nhat_ky_nong_san
                SELECT nkns.NS_id INTO ns_id
                FROM phieu_nhap pn
                JOIN nhat_ky_nong_san nkns ON pn.NKNS_id = nkns.id
                WHERE pn.id = NEW.PN_id;
                
                -- Cập nhật SoLuongTon của nông sản
                UPDATE nong_san 
                SET SoLuongTon = SoLuongTon + so_luong_chenh_lech
                WHERE id = ns_id;
            END
        ');
        
        // Trigger khi DELETE lô hàng - trừ số lượng tồn nông sản
        DB::unprepared('
            CREATE TRIGGER after_lo_hang_delete 
            AFTER DELETE ON lo_hang
            FOR EACH ROW
            BEGIN
                DECLARE ns_id INT;
                
                -- Lấy NS_id từ phieu_nhap -> nhat_ky_nong_san
                SELECT nkns.NS_id INTO ns_id
                FROM phieu_nhap pn
                JOIN nhat_ky_nong_san nkns ON pn.NKNS_id = nkns.id
                WHERE pn.id = OLD.PN_id;
                
                -- Trừ SoLuongTon của nông sản
                UPDATE nong_san 
                SET SoLuongTon = SoLuongTon - OLD.SoLuong
                WHERE id = ns_id;
            END
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_lo_hang_insert');
        DB::unprepared('DROP TRIGGER IF EXISTS after_lo_hang_update');
        DB::unprepared('DROP TRIGGER IF EXISTS after_lo_hang_delete');
    }
};
