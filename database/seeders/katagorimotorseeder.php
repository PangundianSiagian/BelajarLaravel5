<?php

namespace Database\Seeders;

use App\Models\katagorimotor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class katagorimotorseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $katagorimotors = [
            ['katagori_motor' => 'Baru'],
            ['katagori_motor' => 'Second'],
        ];
        foreach ($katagorimotors as $katagorimotor) {
        
            katagorimotor::create($katagorimotor);
        }
    }
}
