<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MotorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
    {
    DB::table('motor')->insert([
        [
            'merk' => 'BEAT',
            'jenis' => 'Matic',
            'cc' => '110',
            'katagori_motor_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'merk' => 'CBR 150R',
            'jenis' => 'Motor Sport',
            'cc' => '150',
            'katagori_motor_id' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'merk' => 'Supra X',
            'jenis' => 'Bebek',
            'cc' => '125',
            'katagori_motor_id' => 2,
            'created_at' => now(), 
            'updated_at' => now(), 
        ],
    ]);
    }
}