{{-- resources/views/encuestas/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nueva Encuesta')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 20px;">Crear Nueva Encuesta</h1>

    <form method="POST" action="{{ route('encuestas.store') }}">
        @csrf

        <div class="form-group">
            <label for="titulo">Título de la encuesta</label>
            <input type="text" id="titulo" name="titulo" class="form-control" value="{{ old('titulo') }}" required>
        </div>

        <div class="form-group">
            <label for="descripcion">Descripción</label>
            <textarea id="descripcion" name="descripcion" class="form-control">{{ old('descripcion') }}</textarea>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="fecha_inicio">Fecha de inicio</label>
                <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ old('fecha_inicio') }}" required>
            </div>

            <div class="form-group">
                <label for="fecha_fin">Fecha de fin</label>
                <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="{{ old('fecha_fin') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="estado">Estado</label>
            <select id="estado" name="estado" class="form-control" required>
                <option value="Activa" {{ old('estado') === 'Activa' ? 'selected' : '' }}>Activa</option>
                <option value="Inactiva" {{ old('estado') === 'Inactiva' ? 'selected' : '' }}>Inactiva</option>
                <option value="Finalizada" {{ old('estado') === 'Finalizada' ? 'selected' : '' }}>Finalizada</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary">Crear Encuesta</button>
            <a href="{{ route('encuestas.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection