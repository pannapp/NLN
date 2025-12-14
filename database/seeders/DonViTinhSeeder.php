<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonViTinhSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('don_vi_tinh')->insert([
            ['Ten' => 'Kg'],
            ['Ten' => 'Tấn'],
            ['Ten' => 'Bao'],
            ['Ten' => 'Thùng'],
            ['Ten' => 'Hộp'],
        ]);
    }
}
