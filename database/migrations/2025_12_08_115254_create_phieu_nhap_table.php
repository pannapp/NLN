<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('phieu_nhap', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('K_id');
            $table->unsignedBigInteger('NKNS_id');
            $table->date('Ngay');
            $table->string('TrangThai', 50);
            $table->integer('SoLuong');
            $table->decimal('DonGia', 12, 2);
            $table->decimal('SoLuongTraVe', 12, 2);
            
            $table->foreign('K_id')->references('id')->on('kho')->onDelete('cascade');
            $table->foreign('NKNS_id')->references('id')->on('nhat_ky_nong_san')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_nhap');
    }
};
