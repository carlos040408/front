<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos para darle más vida -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Servicios Médicos</title>
    
    <style>
        :root {
            --primary-grad: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
            --success-grad: linear-gradient(135deg, #198754 0%, #20c997 100%);
            --bg-color: #f0f2f5;
        }

        body {
            background-color: var(--bg-color);
            font-family: 'Segoe UI', system-ui, sans-serif;
            color: #334155;
        }

        /* Navegación Estilo Glass */
        .custom-nav {
            background: white;
            padding: 12px 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            gap: 10px;
        }

        .btn-nav-custom {
            border-radius: 10px;
            padding: 8px 20px;
            font-weight: 600;
            transition: all 0.3s;
            text-decoration: none;
        }

        /* Card del Formulario */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.1);
            overflow: hidden;
            background: white;
        }

        .card-custom .card-header {
            background: var(--primary-grad);
            color: white;
            padding: 18px 25px;
            border: none;
            font-weight: 700;
        }

        /* Inputs Modernos */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #64748b;
        }

        .form-control {
            border-radius: 12px;
            padding: 10px 15px;
            border: 2px solid #eef2f7;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }

        /* Tabla Estilizada */
        .section-title {
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-container {
            background: white;
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .custom-table thead {
            background: #f8fafc;
        }

        .custom-table th {
            border: none;
            padding: 15px;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .custom-table td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Badges de Autorización */
        .badge-auth {
            padding: 6px 12px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.7rem;
        }

        /* Checkbox estilo Switch */
        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        /* Botón Guardar con degradado */
        .btn-save {
            background: var(--success-grad);
            border: none;
            color: white;
            font-weight: 700;
            border-radius: 12px;
            transition: all 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(25, 135, 84, 0.3);
            color: white;
        }

    </style>
</head>
<body class="container py-5">

    <!-- NAVEGACIÓN -->
    <nav class="mb-5 custom-nav">
        <a href="{{ route('servicios.index') }}" class="btn-nav-custom btn btn-dark">
            <i class="fas fa-stethoscope me-2"></i>Servicios
        </a>
        <a href="{{ route('autorizaciones') }}" class="btn-nav-custom btn btn-outline-dark">
            <i class="fas fa-file-medical me-2"></i>Autorizaciones
        </a>
    </nav>

    <!-- FORMULARIO PARA CREAR SERVICIO -->
    <div class="card card-custom mb-5">
        <div class="card-header d-flex align-items-center">
            <i class="fas fa-plus-circle me-2 fs-4"></i>
            <h5 class="mb-0">Crear Nuevo Servicio Médico</h5>
        </div>
        <div class="card-body p-4">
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
                    <div class="input-group">
                        <span class="input-group-text bg-light" style="border-radius: 12px 0 0 12px; border: 2px solid #eef2f7; border-right: none;">$</span>
                        <input type="number" step="0.01" name="precio" class="form-control" style="border-radius: 0 12px 12px 0;" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-center justify-content-center">
                    <div class="form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" name="requiereAutorizacion" id="reqAuth" style="width: 2.5em; height: 1.25em; cursor: pointer;">
                        <label class="form-check-label ms-2 fw-bold text-muted" for="reqAuth" style="cursor: pointer;">¿Requiere Auth?</label>
                    </div>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-save w-100 py-2">
                        <i class="fas fa-save me-2"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE SERVICIOS -->
    <h3 class="section-title">
        <i class="fas fa-layer-group text-primary"></i> Catálogo de Servicios
    </h3>

    <div class="table-container">
        <table class="table table-hover custom-table m-0">
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre del Servicio</th>
                    <th>Precio</th>
                    <th class="text-center">Requiere Auth</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($servicios as $s)
                <tr>
                    <td class="fw-bold text-primary">{{ $s['codigo'] }}</td>
                    <td class="fw-semibold">{{ $s['nombre'] }}</td>
                    <td>
                        <span class="text-success fw-bold">${{ number_format($s['precio'], 2) }}</span>
                    </td>
                    <td class="text-center">
                        @if($s['requiereAutorizacion'])
                            <span class="badge-auth bg-danger text-white">
                                <i class="fas fa-lock me-1"></i> SÍ
                            </span>
                        @else
                            <span class="badge-auth bg-light text-muted border">
                                <i class="fas fa-unlock me-1"></i> NO
                            </span>
                        @endif
                    </td>
                    <td class="text-center">
                        <form action="{{ route('servicio.destroy', $s['id']) }}" method="POST" onsubmit="return confirm('¿Desea eliminar este servicio permanentemente?')">
                            @csrf 
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm border-0" style="border-radius: 8px;">
                                <i class="fas fa-trash-alt me-1"></i> Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>