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
        Schema::create('nhat_ky_nong_san', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ND_id');
            $table->unsignedBigInteger('NS_id');
            $table->date('NgayBatDau');
            $table->date('NgayThuHoach')->nullable();
            $table->integer('UocLuongSoLuong')->nullable();
            $table->integer('SoLuongThucTe')->nullable();
            $table->float('DienTichThuHoach')->nullable();
            $table->string('GhiChu', 255)->nullable();
            
            $table->foreign('ND_id')->references('id')->on('nong_dan')->onDelete('cascade');
            $table->foreign('NS_id')->references('id')->on('nong_san')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nhat_ky_nong_san');
    }
};
