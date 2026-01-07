<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'campos_detectados',
        'contenido_generado',
    ];

    protected $casts = [
        'campos_detectados' => 'array',
    ];
}

