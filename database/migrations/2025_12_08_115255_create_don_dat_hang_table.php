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
        Schema::create('don_dat_hang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('KH_id');
            $table->unsignedBigInteger('TT_id');
            $table->date('NgayDat');
            $table->date('NgayGiao')->nullable();
            $table->decimal('DatCoc', 12, 2)->default(0);
            $table->decimal('TongTien', 12, 2);
            $table->string('DiaChi', 255);
            $table->string('TinhThanh', 100);
            
            $table->foreign('KH_id')->references('id')->on('khach_hang')->onDelete('cascade');
            $table->foreign('TT_id')->references('id')->on('trang_thai')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('don_dat_hang');
    }
};
