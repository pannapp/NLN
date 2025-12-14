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
        Schema::table('tai_khoan', function (Blueprint $table) {
            if (!Schema::hasColumn('tai_khoan', 'Anh')) {
                $table->string('Anh', 255)->nullable()->after('MatKhau');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tai_khoan', function (Blueprint $table) {
            if (Schema::hasColumn('tai_khoan', 'Anh')) {
                $table->dropColumn('Anh');
            }
        });
    }
};
