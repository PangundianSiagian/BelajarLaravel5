<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class katagorimotor extends Model
{
   protected $table = 'katagori_motor';
   
   protected $fillable = ['katagori_motor'];

public function motors()
{
    return $this->hasMany(Motor::class, 'katagori_motor_id');
}

}