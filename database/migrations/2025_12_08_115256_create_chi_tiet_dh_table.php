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
        Schema::create('chi_tiet_dh', function (Blueprint $table) {
            $table->unsignedBigInteger('DH_id');
            $table->unsignedBigInteger('NS_id');
            $table->unsignedBigInteger('DV_id');
            $table->integer('SoLuong');
            $table->decimal('DonGia', 12, 2);
            
            $table->primary(['DH_id', 'NS_id']);
            $table->foreign('DH_id')->references('id')->on('don_dat_hang')->onDelete('cascade');
            $table->foreign('NS_id')->references('id')->on('nong_san')->onDelete('cascade');
            $table->foreign('DV_id')->references('id')->on('don_vi_tinh')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_dh');
    }
};
