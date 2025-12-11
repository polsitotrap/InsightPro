<?php
// app/Models/Encuesta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class Pregunta extends Model
{
    use HasFactory;

    protected $fillable = [
        'encuesta_id',
        'texto',
        'tipo',
        'orden'
    ];

    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    public function opciones()
    {
        return $this->hasMany(Opcion::class)->orderBy('orden');
    }

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }
}