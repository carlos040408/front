<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Panel de Gestión | Autorizaciones</title>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap');

        :root {
            --brand-primary: #4361ee;
            --brand-success: #06d6a0;
            --brand-warning: #ffd166;
            --brand-danger: #ef476f;
            --brand-dark: #073b4c;
            --bg-body: #f8f9fc;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--brand-dark);
        }

        /* Navbar Minimalista */
        .nav-container {
            background: white;
            padding: 0.75rem;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .nav-tabs-custom {
            display: flex;
            gap: 8px;
        }

        .nav-link-item {
            padding: 10px 24px;
            border-radius: 14px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.2s;
        }

        .nav-link-item.active {
            background: var(--brand-primary);
            color: white;
        }

        .nav-link-item.inactive {
            color: #64748b;
        }

        .nav-link-item.inactive:hover {
            background: #f1f5f9;
            color: var(--brand-primary);
        }

        /* Card de Formulario */
        .main-card {
            background: white;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        }

        .card-accent {
            height: 8px;
            background: var(--brand-warning);
        }

        .card-content {
            padding: 2rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
        }

        .icon-box {
            width: 40px;
            height: 40px;
            background: #fff9eb;
            color: #f59e0b;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* Inputs Estilizados */
        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 8px;
        }

        .custom-input {
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 12px 16px;
            background: #f8fafc;
            transition: 0.3s;
        }

        .custom-input:focus {
            border-color: var(--brand-primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.1);
        }

        /* Tabla Estilo Lista */
        .table-section-title {
            font-weight: 800;
            font-size: 1.5rem;
            margin: 3rem 0 1.5rem;
            color: var(--brand-dark);
        }

        .table-custom {
            background: white;
            border-radius: 24px;
            border: 1px solid #e2e8f0;
            padding: 1rem;
        }

        .table-custom thead th {
            background: #f8fafc;
            border: none;
            padding: 1.2rem;
            color: #64748b;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 12px;
        }

        .table-custom tbody td {
            padding: 1.5rem 1.2rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        /* Badges de Estado */
        .badge-ui {
            padding: 6px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-pending { background: #fff1f2; color: var(--brand-danger); }
        .badge-approved { background: #ecfdf5; color: var(--brand-success); }

        /* Botones Acción */
        .btn-ui {
            border-radius: 12px;
            padding: 10px 20px;
            font-weight: 700;
            font-size: 0.9rem;
            border: none;
            transition: 0.2s;
        }

        .btn-ui-primary {
            background: var(--brand-primary);
            color: white;
        }

        .btn-ui-primary:hover {
            background: #3651d1;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
        }

        .btn-delete {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: #f1f5f9;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-delete:hover {
            background: #fee2e2;
            color: var(--brand-danger);
        }

    </style>
</head>
<body class="container py-4">
    
    <!-- HEADER / NAVEGACIÓN -->
    <header class="nav-container">
        <div class="ps-3 d-flex align-items-center gap-2">
            <div style="width: 32px; height: 32px; background: var(--brand-primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: white;">
                <i class="fas fa-plus-square"></i>
            </div>
            <span class="fw-bold fs-5">MediCore</span>
        </div>
        <nav class="nav-tabs-custom">
            <a href="{{ route('servicios.index') }}" class="nav-link-item inactive">Servicios</a>
            <a href="{{ route('autorizaciones') }}" class="nav-link-item active">Autorizaciones</a>
        </nav>
    </header>

    <!-- FORMULARIO PARA SOLICITAR -->
    <div class="main-card">
        <div class="card-accent"></div>
        <div class="card-content">
            <div class="section-header">
                <div class="icon-box">
                    <i class="fas fa-file-signature"></i>
                </div>
                <h5 class="m-0 fw-bold">Simular Nueva Solicitud</h5>
            </div>

            <form action="{{ route('autorizacion.solicitar') }}" method="POST" class="row g-4">
                @csrf
                <div class="col-md-5">
                    <label class="form-label">Nombre del Paciente</label>
                    <input type="text" name="paciente" class="form-control custom-input" placeholder="Ingrese nombre completo" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label">Servicio Requerido</label>
                    <select name="servicio_id" class="form-select custom-input" required>
                        <option value="">— Seleccionar Servicio —</option>
                        @if(is_array($servicios))
                            @foreach($servicios as $s)
                                <option value="{{ $s['id'] }}">{{ $s['nombre'] }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-ui btn-ui-primary w-100">
                        Generar <i class="fas fa-arrow-right ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TABLA DE AUTORIZACIONES -->
    <h3 class="table-section-title">Bandeja de Solicitudes</h3>
    
    <div class="table-custom">
        <table class="table table-borderless m-0">
            <thead>
                <tr>
                    <th>Información del Paciente</th>
                    <th>Servicio Médico</th>
                    <th>Fecha de Registro</th>
                    <th>Estatus Actual</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($solicitudes as $sol)
                <tr>
                    <td>
                        <div class="fw-bold fs-6">{{ $sol['paciente'] }}</div>
                        <div class="text-muted small">ID Registro: #{{ $sol['id'] }}</div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-notes-medical text-primary"></i>
                            <span class="fw-semibold">{{ $sol['servicio']['nombre'] ?? 'Servicio no especificado' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="text-dark small fw-bold">
                            {{ date('d/m/Y', strtotime($sol['created_at'])) }}
                        </div>
                        <div class="text-muted small">
                            {{ date('H:i', strtotime($sol['created_at'])) }}
                        </div>
                    </td>
                    <td>
                        @if($sol['estatus'] == 'Pendiente')
                            <span class="badge-ui badge-pending">
                                <i class="fas fa-circle-dot small"></i> {{ $sol['estatus'] }}
                            </span>
                        @else
                            <span class="badge-ui badge-approved">
                                <i class="fas fa-check-circle"></i> {{ $sol['estatus'] }}
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-3 align-items-center">
                            @if($sol['estatus'] == 'Pendiente')
                                <form action="{{ route('autorizacion.aprobar', $sol['id']) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button class="btn-ui btn-ui-primary btn-sm px-4">Aprobar</button>
                                </form>
                            @endif

                            <form action="{{ route('autorizacion.eliminar', $sol['id']) }}" method="POST" onsubmit="return confirm('¿Eliminar registro permanentemente?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-delete border-0" title="Eliminar">
                                    <i class="fas fa-trash-can"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="py-4">
                            <i class="fas fa-inbox fa-3x text-light mb-3"></i>
                            <p class="text-muted fw-bold">No hay autorizaciones pendientes por mostrar</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>