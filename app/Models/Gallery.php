<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'galleries';

    protected $fillable = [
        'image',
        'car_id'
    ];
    public function car()
    {
        return $this->belongsTo(Car::class, 'car_id');
    }
}

