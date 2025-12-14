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
        Schema::create('nong_san', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('LNS_id');
            $table->string('Ten', 100);
            $table->string('Anh', 255)->nullable();
            $table->integer('SoLuongTon')->default(0);
            $table->integer('SoLuongUocTinh')->default(0);
            $table->integer('DinhLuong')->nullable();
            
            $table->foreign('LNS_id')->references('id')->on('loai_nong_san')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nong_san');
    }
};
