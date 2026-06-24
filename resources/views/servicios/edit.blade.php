@extends('layouts.app')

@section('title', 'Editar Servicio')
@section('page-title', 'Editar Servicio')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>✏️ Editar: <span style="color:#0056b3">{{ $servicio->codigo }}</span></h2>
        <a href="{{ route('servicios.index') }}" class="btn btn-ghost btn-sm">← Volver</a>
    </div>
    <div class="card-body">

        @if($errors->any())
            <div class="alert alert-danger">
                <div>
                    ❌ <strong>Corrige los siguientes errores:</strong>
                    <ul style="margin-top:8px; padding-left:16px;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('servicios.update', $servicio) }}">
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- Código --}}
                <div class="form-group">
                    <label class="form-label" for="codigo">Código <span class="req">*</span></label>
                    <input id="codigo" name="codigo" type="text"
                           class="form-control {{ $errors->has('codigo') ? 'is-invalid' : '' }}"
                           value="{{ old('codigo', $servicio->codigo) }}"
                           maxlength="20" required>
                    @error('codigo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tipo de Servicio --}}
                <div class="form-group">
                    <label class="form-label" for="tipo_servicio">Tipo de Servicio <span class="req">*</span></label>
                    <select id="tipo_servicio" name="tipo_servicio"
                            class="form-control {{ $errors->has('tipo_servicio') ? 'is-invalid' : '' }}" required>
                        @foreach(['Ambulatorio','Hospitalario','Urgencia','Domiciliario'] as $tipo)
                            <option value="{{ $tipo }}"
                                {{ old('tipo_servicio', $servicio->tipo_servicio) == $tipo ? 'selected' : '' }}>
                                {{ $tipo }}
                            </option>
                        @endforeach
                    </select>
                    @error('tipo_servicio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nombre --}}
                <div class="form-group full">
                    <label class="form-label" for="nombre">Nombre del Servicio <span class="req">*</span></label>
                    <input id="nombre" name="nombre" type="text"
                           class="form-control {{ $errors->has('nombre') ? 'is-invalid' : '' }}"
                           value="{{ old('nombre', $servicio->nombre) }}"
                           maxlength="500" required>
                    @error('nombre')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Estado --}}
                <div class="form-group">
                    <label class="form-label" for="estado">Estado <span class="req">*</span></label>
                    <select id="estado" name="estado"
                            class="form-control {{ $errors->has('estado') ? 'is-invalid' : '' }}" required>
                        <option value="1" {{ old('estado', $servicio->estado) == 1 ? 'selected' : '' }}>✅ Activo</option>
                        <option value="0" {{ old('estado', $servicio->estado) == 0 ? 'selected' : '' }}>❌ Inactivo</option>
                    </select>
                    @error('estado')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Sexo Aplica --}}
                <div class="form-group">
                    <label class="form-label" for="sexo_aplica">Sexo Aplica <span class="req">*</span></label>
                    <select id="sexo_aplica" name="sexo_aplica"
                            class="form-control {{ $errors->has('sexo_aplica') ? 'is-invalid' : '' }}" required>
                        <option value="0"  {{ old('sexo_aplica', $servicio->sexo_aplica) == 0  ? 'selected' : '' }}>🚹 Masculino</option>
                        <option value="1"  {{ old('sexo_aplica', $servicio->sexo_aplica) == 1  ? 'selected' : '' }}>🚺 Femenino</option>
                        <option value="10" {{ old('sexo_aplica', $servicio->sexo_aplica) == 10 ? 'selected' : '' }}>⚤ Ambos</option>
                    </select>
                    @error('sexo_aplica')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Requiere Autorización --}}
                <div class="form-group">
                    <label class="form-label">Opciones</label>
                    <label class="checkbox-group">
                        <input type="checkbox" name="requiere_autorizacion" value="1"
                               {{ old('requiere_autorizacion', $servicio->requiere_autorizacion) ? 'checked' : '' }}>
                        🔐 Requiere Autorización
                    </label>
                </div>

                {{-- Es Vacuna --}}
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <label class="checkbox-group">
                        <input type="checkbox" name="es_vacuna" value="1"
                               {{ old('es_vacuna', $servicio->es_vacuna) ? 'checked' : '' }}>
                        💉 Es Vacuna
                    </label>
                </div>

                {{-- Fecha última actualización (solo info) --}}
                @if($servicio->fecha_ultima_actualizacion)
                <div class="form-group full">
                    <label class="form-label">Última Actualización</label>
                    <input type="text" class="form-control" value="{{ $servicio->fecha_ultima_actualizacion }}" disabled
                           style="opacity:.6; cursor:not-allowed;">
                </div>
                @endif

            </div>

            <div class="form-actions">
                <a href="{{ route('servicios.show', $servicio) }}" class="btn btn-ghost">Ver Detalle</a>
                <a href="{{ route('servicios.index') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 Actualizar Servicio</button>
            </div>
        </form>

    </div>
</div>

@endsection
