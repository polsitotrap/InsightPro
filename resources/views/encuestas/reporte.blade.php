{{-- resources/views/encuestas/reporte.blade.php --}}
@extends('layouts.app')

@section('title', 'Reporte de Encuesta')

@section('content')
<div class="card">
    <h1 style="margin-bottom: 10px;">{{ $encuesta->titulo }}</h1>
    <p style="color: #666; margin-bottom: 20px;">
        Total de respuestas: <strong>{{ $totalRespuestas }}</strong>
    </p>

    <div style="display: flex; gap: 10px; margin-bottom: 30px;">
        <a href="{{ route('encuestas.edit', $encuesta) }}" class="btn btn-primary">Editar Encuesta</a>
        <a href="{{ route('encuestas.index') }}" class="btn btn-secondary">Volver a Mis Encuestas</a>
    </div>

    @if($totalRespuestas === 0)
        <div style="text-align: center; padding: 40px; background: #f8f9fa; border-radius: 8px;">
            <p style="color: #666; font-size: 18px;">Aún no hay respuestas para esta encuesta.</p>
            <p style="color: #999; margin-top: 10px;">Comparte el enlace: {{ url('/e/' . $encuesta->enlace_corto) }}</p>
        </div>
    @else
        @foreach($estadisticas as $stat)
            <div style="background: #f8f9fa; padding: 25px; border-radius: 8px; margin-bottom: 25px;">
                <h3 style="margin-bottom: 20px; color: #2c3e50;">{{ $stat['pregunta'] }}</h3>
                <p style="color: #666; font-size: 14px; margin-bottom: 15px;">Tipo: {{ $stat['tipo'] }}</p>

                @if($stat['tipo'] === 'Texto libre')
                    @if(empty($stat['respuestas']))
                        <p style="color: #999;">Sin respuestas de texto</p>
                    @else
                        <div style="max-height: 300px; overflow-y: auto;">
                            @foreach($stat['respuestas'] as $respuesta)
                                <div style="background: white; padding: 12px; border-radius: 6px; margin-bottom: 10px; border-left: 3px solid #667eea;">
                                    {{ $respuesta }}
                                </div>
                            @endforeach
                        </div>
                    @endif
                @else
                    <table style="width: 100%;">
                        <thead>
                            <tr>
                                <th style="text-align: left;">Opción</th>
                                <th style="text-align: center; width: 100px;">Respuestas</th>
                                <th style="text-align: right; width: 100px;">Porcentaje</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($stat['respuestas'] as $respuesta)
                                <tr>
                                    <td>{{ $respuesta['opcion'] }}</td>
                                    <td style="text-align: center;">{{ $respuesta['count'] }}</td>
                                    <td style="text-align: right;">
                                        <strong>{{ $respuesta['porcentaje'] }}%</strong>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="3" style="padding: 0; border: none;">
                                        <div style="background: #e0e0e0; height: 8px; border-radius: 4px; overflow: hidden;">
                                            <div style="background: blue; height: 100%; width: {{ $respuesta['porcentaje'] }}%; transition: width 0.3s;"></div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        @endforeach
    @endif
</div>
@endsection