<?php
// app/Models/Encuesta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;



class Respuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'encuesta_id',
        'pregunta_id',
        'opcion_id',
        'texto_libre',
        'session_id'
    ];

    public function encuesta()
    {
        return $this->belongsTo(Encuesta::class);
    }

    public function pregunta()
    {
        return $this->belongsTo(Pregunta::class);
    }

    public function opcion()
    {
        return $this->belongsTo(Opcion::class);
    }
}