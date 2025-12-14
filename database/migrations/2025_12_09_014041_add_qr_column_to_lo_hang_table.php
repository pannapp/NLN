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
        Schema::table('lo_hang', function (Blueprint $table) {
            $table->string('QR', 255)->nullable()->after('SoLuong')->comment('Đường dẫn file QR code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lo_hang', function (Blueprint $table) {
            $table->dropColumn('QR');
        });
    }
};
