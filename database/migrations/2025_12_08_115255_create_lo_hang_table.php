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
        Schema::create('lo_hang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('PN_id');
            $table->unsignedBigInteger('DV_id');
            $table->date('NgaySX');
            $table->date('HSD');
            $table->integer('SoLuong');
            $table->integer('SoLuongTon');
            $table->float('DinhLuong');
            $table->string('TrangThai', 50);
            
            $table->foreign('PN_id')->references('id')->on('phieu_nhap')->onDelete('cascade');
            $table->foreign('DV_id')->references('id')->on('don_vi_tinh')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lo_hang');
    }
};
