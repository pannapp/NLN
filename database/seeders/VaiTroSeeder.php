<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VaiTroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vai_tro')->insert([
            ['Ten' => 'Admin'],
            ['Ten' => 'Nhân viên kho'],
            ['Ten' => 'Nông dân'],
            ['Ten' => 'Khách hàng'],
        ]);
    }
}
