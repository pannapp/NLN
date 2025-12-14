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
        Schema::create('don_gia', function (Blueprint $table) {
            $table->dateTime('Ngay');
            $table->unsignedBigInteger('NS_id');
            $table->decimal('DonGiaThuMua', 12, 2);
            $table->decimal('DonGiaBan', 12, 2);
            
            $table->primary(['Ngay', 'NS_id']);
            $table->foreign('Ngay')->references('Ngay')->on('ngay')->onDelete('cascade');
            $table->foreign('NS_id')->references('id')->on('nong_san')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('don_gia');
    }
};
