{{-- resources/views/encuestas/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Editar Encuesta')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 20px;">Editar Encuesta</h1>

    <form method="POST" action="{{ route('encuestas.update', $encuesta) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="titulo">Título de la encuesta</label>
            <input type="text" id="titulo" name="titulo" class="form-control" value="{{ old('titulo', $encuesta->titulo) }}" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" class="form-control">{{ old('descripcion', $encuesta->descripcion) }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="fecha_inicio">Fecha de inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio', $encuesta->fecha_inicio->format('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="fecha_fin">Fecha de fin</label>
                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="{{ old('fecha_fin', $encuesta->fecha_fin->format('Y-m-d')) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" class="form-control" required>
                <option value="Activa" {{ $encuesta->estado === 'Activa' ? 'selected' : '' }}>Activa</option>
                <option value="Inactiva" {{ $encuesta->estado === 'Inactiva' ? 'selected' : '' }}>Inactiva</option>
                <option value="Finalizada" {{ $encuesta->estado === 'Finalizada' ? 'selected' : '' }}>Finalizada</option>
            </select>
        </div>

        <div class="form-group">
            <label>Enlace público</label>
            <input type="text" class="form-control" value="{{ url('/e/' . $encuesta->enlace_corto) }}" readonly>
            <small style="color: #666;">Comparte este enlace para que otros respondan la encuesta</small>
        </div>

        <div style="display: flex; gap: 10px; margin-bottom: 30px;">
            <button type="submit" class="btn btn-primary">Actualizar Encuesta</button>
            <a href="{{ route('encuestas.index') }}" class="btn btn-secondary">Volver</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2>Preguntas de la Encuesta</h2>
        <button onclick="toggleFormulario()" class="btn btn-success">Agregar Pregunta</button>
    </div>

    <div id="formularioPregunta" style="display: none; background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h3 style="margin-bottom: 15px;">Nueva Pregunta</h3>
        <form method="POST" action="{{ route('preguntas.store', $encuesta) }}">
            @csrf

            <div class="form-group">
                <label for="texto">Pregunta</label>
                <input type="text" id="texto" name="texto" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="tipo">Tipo de respuesta</label>
                <select id="tipo" name="tipo" class="form-control" onchange="toggleOpciones()" required>
                    <option value="Selección única">Selección única</option>
                    <option value="Selección múltiple">Selección múltiple</option>
                    <option value="Texto libre">Texto libre</option>
                </select>
            </div>

            <div id="opcionesContainer">
                <label>Opciones de respuesta</label>
                <div id="opcionesList">
                    <div class="form-group">
                        <input type="text" name="opciones[]" class="form-control" placeholder="Opción 1">
                    </div>
                    <div class="form-group">
                        <input type="text" name="opciones[]" class="form-control" placeholder="Opción 2">
                    </div>
                </div>
                <button type="button" onclick="agregarOpcion()" class="btn btn-secondary">Agregar Opción</button>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-success">Guardar Pregunta</button>
                <button type="button" onclick="toggleFormulario()" class="btn btn-secondary">Cancelar</button>
            </div>
        </form>
    </div>

    @if($encuesta->preguntas->isEmpty())
        <p style="text-align: center; color: #666; padding: 20px;">No hay preguntas. Agrega la primera pregunta.</p>
    @else
        @foreach($encuesta->preguntas as $pregunta)
        <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div style="flex: 1;">
                    <h4 style="margin-bottom: 10px;">{{ $pregunta->texto }}</h4>
                    <p style="color: #666; font-size: 14px; margin-bottom: 10px;">Tipo: {{ $pregunta->tipo }}</p>
                    
                    @if($pregunta->tipo !== 'Texto libre')
                        <ul style="margin-left: 20px;">
                            @foreach($pregunta->opciones as $opcion)
                                <li>{{ $opcion->texto }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
                <form method="POST" action="{{ route('preguntas.destroy', [$encuesta, $pregunta]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('¿Eliminar esta pregunta?')">Eliminar</button>
                </form>
            </div>
        </div>
        @endforeach
    @endif
</div>

<script>
    let contadorOpciones = 2;

    function toggleFormulario() {
        const form = document.getElementById('formularioPregunta');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }

    function toggleOpciones() {
        const tipo = document.getElementById('tipo').value;
        const container = document.getElementById('opcionesContainer');
        container.style.display = tipo === 'Texto libre' ? 'none' : 'block';
    }

    function agregarOpcion() {
        contadorOpciones++;
        const div = document.createElement('div');
        div.className = 'form-group';
        div.innerHTML = `<input type="text" name="opciones[]" class="form-control" placeholder="Opción ${contadorOpciones}">`;
        document.getElementById('opcionesList').appendChild(div);
    }

    toggleOpciones();
</script>
@endsection