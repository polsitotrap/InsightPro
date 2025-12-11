<?php
// app/Http/Controllers/EncuestaController.php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EncuestaController extends Controller
{
    public function index()
    {
        $encuestas = Encuesta::where('user_id', Auth::id())
            ->with('preguntas')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('encuestas.index', compact('encuestas'));
    }

    public function create()
    {
        return view('encuestas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'nullable',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:Activa,Inactiva,Finalizada'
        ]);

        $encuesta = Encuesta::create([
            'user_id' => Auth::id(),
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'estado' => $request->estado,
        ]);

        return redirect()->route('encuestas.edit', $encuesta)
            ->with('success', 'Encuesta creada exitosamente. Ahora puedes agregar preguntas.');
    }

    public function edit(Encuesta $encuesta)
    {
        if ($encuesta->user_id !== Auth::id()) {
            abort(403);
        }

        $encuesta->load('preguntas.opciones');
        return view('encuestas.edit', compact('encuesta'));
    }

    public function update(Request $request, Encuesta $encuesta)
    {
        if ($encuesta->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'titulo' => 'required|max:255',
            'descripcion' => 'nullable',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:Activa,Inactiva,Finalizada'
        ]);

        $encuesta->update($request->all());

        return redirect()->route('encuestas.index')
            ->with('success', 'Encuesta actualizada exitosamente.');
    }

    public function destroy(Encuesta $encuesta)
    {
        if ($encuesta->user_id !== Auth::id()) {
            abort(403);
        }

        $encuesta->delete();

        return redirect()->route('encuestas.index')
            ->with('success', 'Encuesta eliminada exitosamente.');
    }

    public function show($enlaceCorto)
    {
        $encuesta = Encuesta::where('enlace_corto', $enlaceCorto)
            ->where('estado', 'Activa')
            ->with('preguntas.opciones')
            ->firstOrFail();

        return view('encuestas.show', compact('encuesta'));
    }

    public function reporte(Encuesta $encuesta)
    {
        if ($encuesta->user_id !== Auth::id()) {
            abort(403);
        }

        $encuesta->load(['preguntas.opciones', 'respuestas.pregunta', 'respuestas.opcion']);
        
        // Obtener estadísticas
        $totalRespuestas = $encuesta->respuestas()
            ->distinct('session_id')
            ->count('session_id');

        $estadisticas = [];
        foreach ($encuesta->preguntas as $pregunta) {
            $stats = [
                'pregunta' => $pregunta->texto,
                'tipo' => $pregunta->tipo,
                'respuestas' => []
            ];

            if ($pregunta->tipo === 'Texto libre') {
                $stats['respuestas'] = $pregunta->respuestas()
                    ->whereNotNull('texto_libre')
                    ->pluck('texto_libre')
                    ->toArray();
            } else {
                foreach ($pregunta->opciones as $opcion) {
                    $count = $pregunta->respuestas()
                        ->where('opcion_id', $opcion->id)
                        ->count();
                    
                    $stats['respuestas'][] = [
                        'opcion' => $opcion->texto,
                        'count' => $count,
                        'porcentaje' => $totalRespuestas > 0 ? round(($count / $totalRespuestas) * 100, 1) : 0
                    ];
                }
            }

            $estadisticas[] = $stats;
        }

        return view('encuestas.reporte', compact('encuesta', 'totalRespuestas', 'estadisticas'));
    }
}
