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
        Schema::create('khach_hang', function (Blueprint $table) {
            $table->id();
            $table->string('Ten_TK', 50)->nullable();
            $table->string('Ten', 100);
            $table->string('Email', 100);
            $table->string('SDT', 15);
            $table->string('DiaChi', 255)->nullable();
            
            $table->foreign('Ten_TK')->references('Ten')->on('tai_khoan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('khach_hang');
    }
};
