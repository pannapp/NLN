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
        Schema::table('phieu_xuat', function (Blueprint $table) {
            $table->string('TrangThai', 50)->default('Chờ xuất')->after('TriGia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('phieu_xuat', function (Blueprint $table) {
            $table->dropColumn('TrangThai');
        });
    }
};
