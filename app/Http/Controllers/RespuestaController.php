<?php
namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RespuestaController extends Controller
{
    public function store(Request $request, $enlaceCorto)
    {
        $encuesta = Encuesta::where('enlace_corto', $enlaceCorto)
            ->where('estado', 'Activa')
            ->with('preguntas.opciones')
            ->firstOrFail();

        $sessionId = $request->session()->get('respuesta_session_id', Str::uuid()->toString());
        $request->session()->put('respuesta_session_id', $sessionId);

        $validationRules = [];
        foreach ($encuesta->preguntas as $pregunta) {
            if ($pregunta->tipo === 'Texto libre') {
                $validationRules["pregunta_{$pregunta->id}"] = 'required|string';
            } else {
                $validationRules["pregunta_{$pregunta->id}"] = 'required';
            }
        }

        $request->validate($validationRules);

        foreach ($encuesta->preguntas as $pregunta) {
            $respuestaKey = "pregunta_{$pregunta->id}";
            
            if ($pregunta->tipo === 'Texto libre') {
                $encuesta->respuestas()->create([
                    'pregunta_id' => $pregunta->id,
                    'texto_libre' => $request->input($respuestaKey),
                    'session_id' => $sessionId
                ]);
            } elseif ($pregunta->tipo === 'Selección múltiple') {
                $opciones = $request->input($respuestaKey, []);
                foreach ($opciones as $opcionId) {
                    $encuesta->respuestas()->create([
                        'pregunta_id' => $pregunta->id,
                        'opcion_id' => $opcionId,
                        'session_id' => $sessionId
                    ]);
                }
            } else {
                $encuesta->respuestas()->create([
                    'pregunta_id' => $pregunta->id,
                    'opcion_id' => $request->input($respuestaKey),
                    'session_id' => $sessionId
                ]);
            }
        }

        return redirect()->route('encuestas.gracias')
            ->with('success', '¡Gracias por completar la encuesta!');
    }

    public function gracias()
    {
        return view('encuestas.gracias');
    }
}
