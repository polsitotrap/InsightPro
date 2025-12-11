<?php
// app/Models/Encuesta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Encuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'titulo',
        'descripcion',
        'fecha_inicio',
        'fecha_fin',
        'estado',
        'enlace_corto'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($encuesta) {
            if (empty($encuesta->enlace_corto)) {
                $encuesta->enlace_corto = Str::random(8);
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class)->orderBy('orden');
    }

    public function respuestas()
    {
        return $this->hasMany(Respuesta::class);
    }
}

// app/Models/Pregunta.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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