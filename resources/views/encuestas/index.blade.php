{{-- resources/views/encuestas/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Mis Encuestas')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h1>Gestión de Encuestas</h1>
        <a href="{{ route('encuestas.create') }}" class="btn btn-primary">Nueva Encuesta</a>
    </div>

    @if($encuestas->isEmpty())
        <p style="text-align: center; color: #666; padding: 40px;">No tienes encuestas creadas. ¡Crea tu primera encuesta!</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Estado</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Preguntas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($encuestas as $encuesta)
                <tr>
                    <td>{{ $encuesta->titulo }}</td>
                    <td>
                        @if($encuesta->estado === 'Activa')
                            <span class="badge badge-success">Activa</span>
                        @elseif($encuesta->estado === 'Inactiva')
                            <span class="badge badge-warning">Inactiva</span>
                        @else
                            <span class="badge badge-danger">Finalizada</span>
                        @endif
                    </td>
                    <td>{{ $encuesta->fecha_inicio->format('d/m/Y') }}</td>
                    <td>{{ $encuesta->fecha_fin->format('d/m/Y') }}</td>
                    <td>{{ $encuesta->preguntas->count() }}</td>
                    <td>
                        <a href="{{ route('encuestas.edit', $encuesta) }}" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px;">Editar</a>
                        <a href="{{ route('encuestas.reporte', $encuesta) }}" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Reporte</a>
                        <form method="POST" action="{{ route('encuestas.destroy', $encuesta) }}" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection