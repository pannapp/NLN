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
        Schema::create('chi_tiet_px', function (Blueprint $table) {
            $table->unsignedBigInteger('PX_id');
            $table->unsignedBigInteger('LH_id');
            $table->integer('SoLuong');
            $table->string('DonViTinh', 50);
            
            $table->primary(['PX_id', 'LH_id']);
            $table->foreign('PX_id')->references('id')->on('phieu_xuat')->onDelete('cascade');
            $table->foreign('LH_id')->references('id')->on('lo_hang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chi_tiet_px');
    }
};
