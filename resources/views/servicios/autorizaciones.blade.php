<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Panel de Autorizaciones</title>
</head>
<body class="container py-5">
    <nav class="mb-4">
        <a href="{{ route('servicios.index') }}" class="btn btn-outline-dark">Servicios</a>
        <a href="{{ route('autorizaciones') }}" class="btn btn-dark">Autorizaciones</a>
    </nav>

    <!-- FORMULARIO PARA SOLICITAR (SIMULACIÓN) -->
    <div class="card mb-5 border-warning shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Simular Nueva Solicitud de Paciente</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('autorizacion.solicitar') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">Nombre del Paciente</label>
                    <input type="text" name="paciente" class="form-control" placeholder="Ej: Juan Pérez" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Servicio a Solicitar</label>
                    <select name="servicio_id" class="form-select" required>
                        <option value="">Seleccione un servicio...</option>
                        <select name="servicio_id" class="form-select" required>
    <option value="">Seleccione un servicio...</option>
    @if(is_array($servicios))
        @foreach($servicios as $s)
            <option value="{{ $s['id'] }}">{{ $s['nombre'] }}</option>
        @endforeach
    @endif
</select>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-warning w-100">Enviar Solicitud</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE AUTORIZACIONES -->
    <h3>Bandeja de Entrada de Autorizaciones</h3>
    <table class="table table-bordered table-hover shadow-sm">
        <thead class="table-info">
            <tr>
                <th>Paciente</th>
                <th>Servicio</th>
                <th>Fecha Solicitud</th>
                <th>Estatus</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse($solicitudes as $sol)
            <tr>
                <td>{{ $sol['paciente'] }}</td>
                <td>{{ $sol['servicio']['nombre'] ?? 'Servicio no encontrado' }}</td>
                <td>{{ date('d/m/Y H:i', strtotime($sol['created_at'])) }}</td>
                <td>
                    <span class="badge {{ $sol['estatus'] == 'Pendiente' ? 'bg-warning text-dark' : 'bg-success' }}">
                        {{ $sol['estatus'] }}
                    </span>
                </td>
                <td class="d-flex gap-2">
                    @if($sol['estatus'] == 'Pendiente')
                        <form action="{{ route('autorizacion.aprobar', $sol['id']) }}" method="POST">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-primary">Aprobar</button>
                        </form>
                    @endif

                    <form action="{{ route('autorizacion.eliminar', $sol['id']) }}" method="POST" onsubmit="return confirm('¿Eliminar registro?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center text-muted">No hay solicitudes registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>