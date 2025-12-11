<?php
namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Pregunta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreguntaController extends Controller
{
    public function store(Request $request, Encuesta $encuesta)
    {
        if ($encuesta->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'texto' => 'required',
            'tipo' => 'required|in:Selección única,Selección múltiple,Texto libre',
            'opciones' => 'required_unless:tipo,Texto libre|array|min:2',
            'opciones.*' => 'required|string'
        ]);

        $orden = $encuesta->preguntas()->max('orden') + 1;

        $pregunta = $encuesta->preguntas()->create([
            'texto' => $request->texto,
            'tipo' => $request->tipo,
            'orden' => $orden
        ]);

        if ($request->tipo !== 'Texto libre' && $request->has('opciones')) {
            foreach ($request->opciones as $index => $textoOpcion) {
                if (!empty(trim($textoOpcion))) {
                    $pregunta->opciones()->create([
                        'texto' => $textoOpcion,
                        'orden' => $index
                    ]);
                }
            }
        }

        return redirect()->route('encuestas.edit', $encuesta)
            ->with('success', 'Pregunta agregada exitosamente.');
    }

    public function destroy(Encuesta $encuesta, Pregunta $pregunta)
    {
        if ($encuesta->user_id !== Auth::id() || $pregunta->encuesta_id !== $encuesta->id) {
            abort(403);
        }

        $pregunta->delete();

        return redirect()->route('encuestas.edit', $encuesta)
            ->with('success', 'Pregunta eliminada exitosamente.');
    }
}