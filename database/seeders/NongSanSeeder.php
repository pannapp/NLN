<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NongSanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('nong_san')->insert([
            // Trái cây
            ['LNS_id' => 1, 'Ten' => 'Xoài', 'Anh' => null, 'SoLuongTon' => 500, 'SoLuongUocTinh' => 800],
            ['LNS_id' => 1, 'Ten' => 'Táo', 'Anh' => null, 'SoLuongTon' => 300, 'SoLuongUocTinh' => 500],
            ['LNS_id' => 1, 'Ten' => 'Cam', 'Anh' => null, 'SoLuongTon' => 400, 'SoLuongUocTinh' => 600],
            ['LNS_id' => 1, 'Ten' => 'Quýt', 'Anh' => null, 'SoLuongTon' => 350, 'SoLuongUocTinh' => 550],
            // Rau
            ['LNS_id' => 2, 'Ten' => 'Rau cải', 'Anh' => null, 'SoLuongTon' => 200, 'SoLuongUocTinh' => 400],
            ['LNS_id' => 2, 'Ten' => 'Rau xà lách', 'Anh' => null, 'SoLuongTon' => 150, 'SoLuongUocTinh' => 300],
        ]);
    }
}
