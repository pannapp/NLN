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
        Schema::create('phieu_xuat', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('K_id');
            $table->unsignedBigInteger('DH_id');
            $table->date('Ngay');
            $table->decimal('TriGia', 12, 2);
            
            $table->foreign('K_id')->references('id')->on('kho')->onDelete('cascade');
            $table->foreign('DH_id')->references('id')->on('don_dat_hang')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('phieu_xuat');
    }
};
