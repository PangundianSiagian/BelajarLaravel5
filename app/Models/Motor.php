<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $table = 'motor';
    protected $fillable = ['merk', 'jenis', 'cc', 'katagori_motor_id'];

    public function katagorimotor()
    {
        return $this->belongsTo(katagorimotor::class, 'katagori_motor_id');
    }
}