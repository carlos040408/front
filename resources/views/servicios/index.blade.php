<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Servicios Médicos</title>
</head>
<body class="container py-5">
    <nav class="mb-4">
        <a href="{{ route('servicios.index') }}" class="btn btn-dark">Servicios</a>
        <a href="{{ route('autorizaciones') }}" class="btn btn-outline-dark">Autorizaciones</a>
    </nav>

    <!-- FORMULARIO PARA CREAR SERVICIO -->
    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Crear Nuevo Servicio Médico</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('servicio.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-2">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" placeholder="Ej: RAD-01" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nombre del Servicio</label>
                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Radiografía" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" name="precio" class="form-control" placeholder="0.00" required>
                </div>
                <div class="col-md-2 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="requiereAutorizacion" id="reqAuth">
                        <label class="form-check-label" for="reqAuth">¿Requiere Auth?</label>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-success w-100">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE SERVICIOS -->
    <h3>Catálogo de Servicios</h3>
    <table class="table table-hover border">
        <thead class="table-dark">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Requiere Auth</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servicios as $s)
            <tr>
                <td>{{ $s['codigo'] }}</td>
                <td>{{ $s['nombre'] }}</td>
                <td>${{ number_format($s['precio'], 2) }}</td>
                <td>
                    @if($s['requiereAutorizacion'])
                        <span class="badge bg-danger">SÍ</span>
                    @else
                        <span class="badge bg-info text-dark">NO</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('servicio.destroy', $s['id']) }}" method="POST" onsubmit="return confirm('¿Eliminar servicio?')">
                        @csrf 
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>