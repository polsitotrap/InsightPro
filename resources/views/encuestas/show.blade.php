{{-- resources/views/encuestas/show.blade.php (Vista pública para responder) --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $encuesta->titulo }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: blue; min-height: 100vh; padding: 40px 20px; }
        .container { max-width: 700px; margin: 0 auto; }
        .card { background: white; border-radius: 12px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .logo { text-align: center; color: blue; font-size: 28px; font-weight: bold; margin-bottom: 10px; }
        h1 { color: #2c3e50; margin-bottom: 10px; font-size: 28px; }
        .descripcion { color: #666; margin-bottom: 30px; line-height: 1.6; }
        .pregunta { background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px; }
        .pregunta h3 { color: #2c3e50; margin-bottom: 15px; font-size: 18px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 8px; cursor: pointer; padding: 10px; background: white; border-radius: 6px; border: 2px solid #e0e0e0; transition: all 0.3s; }
        label:hover { border-color: #667eea; background: #f0f4ff; }
        input[type="radio"], input[type="checkbox"] { margin-right: 10px; }
        input[type="text"], textarea { width: 100%; padding: 12px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; }
        textarea { resize: vertical; min-height: 100px; font-family: Arial, sans-serif; }
        .btn { display: inline-block; padding: 15px 40px; background: blue; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; width: 100%; }
        .btn:hover { background: #5568d3; }
        .alert { padding: 15px; border-radius: 6px; margin-bottom: 20px; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">InsightPro</div>
            <h1>{{ $encuesta->titulo }}</h1>
            
            @if($encuesta->descripcion)
                <p class="descripcion">{{ $encuesta->descripcion }}</p>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Por favor completa todos los campos requeridos.</strong>
                </div>
            @endif

            <form method="POST" action="{{ route('encuestas.responder', $encuesta->enlace_corto) }}">
                @csrf

                @foreach($encuesta->preguntas as $index => $pregunta)
                    <div class="pregunta">
                        <h3>{{ $index + 1 }}. {{ $pregunta->texto }}</h3>

                        @if($pregunta->tipo === 'Texto libre')
                            <textarea name="pregunta_{{ $pregunta->id }}" required>{{ old('pregunta_' . $pregunta->id) }}</textarea>
                        
                        @elseif($pregunta->tipo === 'Selección múltiple')
                            @foreach($pregunta->opciones as $opcion)
                                <div class="form-group">
                                    <label>
                                        <input type="checkbox" 
                                               name="pregunta_{{ $pregunta->id }}[]" 
                                               value="{{ $opcion->id }}"
                                               {{ is_array(old('pregunta_' . $pregunta->id)) && in_array($opcion->id, old('pregunta_' . $pregunta->id)) ? 'checked' : '' }}>
                                        {{ $opcion->texto }}
                                    </label>
                                </div>
                            @endforeach
                        
                        @else {{-- Selección única --}}
                            @foreach($pregunta->opciones as $opcion)
                                <div class="form-group">
                                    <label>
                                        <input type="radio" 
                                               name="pregunta_{{ $pregunta->id }}" 
                                               value="{{ $opcion->id }}"
                                               {{ old('pregunta_' . $pregunta->id) == $opcion->id ? 'checked' : '' }}
                                               required>
                                        {{ $opcion->texto }}
                                    </label>
                                </div>
                            @endforeach
                        @endif
                    </div>
                @endforeach

                <button type="submit" class="btn">Enviar Respuestas</button>
            </form>
        </div>
    </div>
</body>
</html>