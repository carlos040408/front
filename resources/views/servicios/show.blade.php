@extends('layouts.app')

@section('title', 'Detalle del Servicio')
@section('page-title', 'Detalle del Servicio')

@section('content')

<div class="card">
    <div class="card-header">
        <div style="display:flex; align-items:center; gap:12px;">
            <h2>🩺 {{ $servicio->nombre }}</h2>
            @if($servicio->estado)
                <span class="badge badge-active">Activo</span>
            @else
                <span class="badge badge-inactive">Inactivo</span>
            @endif
        </div>
        <div style="display:flex; gap:8px;">
            <a href="{{ route('servicios.edit', $servicio) }}" class="btn btn-success btn-sm">✏️ Editar</a>
            <a href="{{ route('servicios.index') }}" class="btn btn-ghost btn-sm">← Volver</a>
        </div>
    </div>

    <div class="card-body">
        <div class="detail-grid">

            <div class="detail-item">
                <span class="detail-label">Código</span>
                <span class="detail-value">
                    <code style="background:#f4f4f4; padding:4px 10px; border-radius:6px; color:#0056b3; font-size:.9rem;">
                        {{ $servicio->codigo }}
                    </code>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Tipo de Servicio</span>
                <span class="detail-value">
                    <span class="badge badge-type">{{ $servicio->tipo_servicio }}</span>
                </span>
            </div>

            <div class="detail-item full">
                <span class="detail-label">Nombre del Servicio</span>
                <span class="detail-value" style="font-size:1rem;">{{ $servicio->nombre }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Sexo Aplica</span>
                <span class="detail-value">
                    @php
                        $sexo = match((string)$servicio->sexo_aplica) {
                            '0'  => '🚹 Masculino',
                            '1'  => '🚺 Femenino',
                            '10' => '⚤ Ambos',
                            default => '—',
                        };
                    @endphp
                    {{ $sexo }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Estado</span>
                <span class="detail-value">
                    {{ $servicio->estado ? '✅ Activo' : '❌ Inactivo' }}
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Requiere Autorización</span>
                <span class="detail-value">{{ $servicio->requiere_autorizacion ? '🔐 Sí' : 'No' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Es Vacuna</span>
                <span class="detail-value">{{ $servicio->es_vacuna ? '💉 Sí' : 'No' }}</span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Fecha de Registro</span>
                <span class="detail-value">{{ $servicio->fecha_registro }}</span>
            </div>

            @if($servicio->fecha_ultima_actualizacion)
            <div class="detail-item">
                <span class="detail-label">Última Actualización</span>
                <span class="detail-value">{{ $servicio->fecha_ultima_actualizacion }}</span>
            </div>
            @endif

        </div>

        {{-- Danger zone --}}
        <div style="margin-top:32px; padding-top:20px; border-top:1px solid #eee;">
            <p style="font-size:.8rem; color:#666; margin-bottom:12px;">Zona de acciones irreversibles</p>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                @if($servicio->estado)
                <form method="POST" action="{{ route('servicios.inactivar', $servicio) }}"
                      onsubmit="return confirm('¿Inactivar este servicio?')">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-warn">🚫 Inactivar Servicio</button>
                </form>
                @endif

                <form method="POST" action="{{ route('servicios.destroy', $servicio) }}"
                      onsubmit="return confirm('¿Eliminar definitivamente? Esta acción no se puede deshacer.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑️ Eliminar Servicio</button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
