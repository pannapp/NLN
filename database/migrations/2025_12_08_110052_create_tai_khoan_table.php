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
        Schema::create('tai_khoan', function (Blueprint $table) {
            $table->string('Ten', 50)->primary();
            $table->unsignedBigInteger('VT_id')->nullable();
            $table->string('MatKhau', 255);
            $table->string('Anh', 255)->nullable();
            
            $table->foreign('VT_id')->references('id')->on('vai_tro')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tai_khoan');
    }
};
