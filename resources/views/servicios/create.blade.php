@extends('layouts.app')

@section('title', 'Nuevo Servicio')
@section('page-title', 'Crear Nuevo Servicio')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>➕ Registrar Servicio</h2>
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

        <form method="POST" action="{{ route('servicios.store') }}">
            @csrf

            <div class="form-grid">

                {{-- Código --}}
                <div class="form-group">
                    <label class="form-label" for="codigo">Código <span class="req">*</span></label>
                    <input id="codigo" name="codigo" type="text"
                           class="form-control {{ $errors->has('codigo') ? 'is-invalid' : '' }}"
                           value="{{ old('codigo') }}"
                           placeholder="Ej: SVC-001"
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
                        <option value="">— Seleccionar —</option>
                        @foreach(['Ambulatorio','Hospitalario','Urgencia','Domiciliario'] as $tipo)
                            <option value="{{ $tipo }}" {{ old('tipo_servicio') == $tipo ? 'selected' : '' }}>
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
                           value="{{ old('nombre') }}"
                           placeholder="Descripción completa del servicio"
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
                        <option value="">— Seleccionar —</option>
                        <option value="1" {{ old('estado') == '1' ? 'selected' : '' }}>✅ Activo</option>
                        <option value="0" {{ old('estado') == '0' ? 'selected' : '' }}>❌ Inactivo</option>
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
                        <option value="">— Seleccionar —</option>
                        <option value="0"  {{ old('sexo_aplica') == '0'  ? 'selected' : '' }}>🚹 Masculino</option>
                        <option value="1"  {{ old('sexo_aplica') == '1'  ? 'selected' : '' }}>🚺 Femenino</option>
                        <option value="10" {{ old('sexo_aplica') == '10' ? 'selected' : '' }}>⚤ Ambos</option>
                    </select>
                    @error('sexo_aplica')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Requiere Autorización --}}
                <div class="form-group">
                    <label class="form-label">Opciones adicionales</label>
                    <label class="checkbox-group">
                        <input type="checkbox" name="requiere_autorizacion" value="1"
                               {{ old('requiere_autorizacion') ? 'checked' : '' }}>
                        🔐 Requiere Autorización
                    </label>
                </div>

                {{-- Es Vacuna --}}
                <div class="form-group">
                    <label class="form-label">&nbsp;</label>
                    <label class="checkbox-group">
                        <input type="checkbox" name="es_vacuna" value="1"
                               {{ old('es_vacuna') ? 'checked' : '' }}>
                        💉 Es Vacuna
                    </label>
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('servicios.index') }}" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary">💾 Guardar Servicio</button>
            </div>
        </form>

    </div>
</div>

@endsection
