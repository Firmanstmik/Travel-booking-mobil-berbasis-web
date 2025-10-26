<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    use HasFactory;

    // Tentukan kolom yang boleh diisi secara mass-assignment
    protected $fillable = [
        'main_title',
        'main_description',
        'main_image',
        'sections'
    ];

    // Tentukan kolom yang akan di-cast menjadi array
    protected $casts = [
        'sections' => 'array',  // Laravel akan mengonversi JSON menjadi array otomatis
    ];
}

