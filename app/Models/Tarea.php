<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    // Campos permitidos para inserción y actualización masiva
    protected $fillable = [

        'titulo',

        'descripcion',

        'estado',

    ];
}

