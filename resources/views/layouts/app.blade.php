<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de Gestión de Servicios Médicos">
    <title>@yield('title', 'Servicios') — GestiónMed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #0056b3;
            color: white;
            padding: 1rem;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 1.8rem;
        }
        header p {
            margin: 5px 0 0;
            font-size: 0.9rem;
            opacity: 0.8;
        }
        nav {
            background-color: #e9ecef;
            padding: 0.8rem;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }
        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #0056b3;
            font-weight: bold;
        }
        nav a:hover, nav a.active {
            text-decoration: underline;
        }
        .container {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 6px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-danger { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        /* Componentes Básicos */
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        th { background-color: #f9f9f9; color: #555; text-transform: uppercase; font-size: 0.85em; }
        
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; color: white; display: inline-block; font-size: 0.9em; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.9; }
        .btn-primary { background-color: #0056b3; }
        .btn-success { background-color: #28a745; }
        .btn-danger { background-color: #dc3545; }
        .btn-warn { background-color: #ffc107; color: #212529; }
        .btn-ghost { background-color: #f1f1f1; color: #333; border: 1px solid #ddd; }
        .btn-sm { padding: 5px 10px; font-size: 0.8em; }
        
        .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-family: inherit; }
        .form-label { margin-bottom: 6px; font-weight: bold; font-size: 0.9em; color: #444; }
        .form-label .req { color: red; }
        
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 0.75em; color: white; display: inline-block; }
        .badge-active { background-color: #28a745; }
        .badge-inactive { background-color: #dc3545; }
        .badge-type { background-color: #17a2b8; }
        
        /* Layout structures used in views */
        .stats-row { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 25px; }
        .stat-card { background: #f8f9fa; padding: 20px; border: 1px solid #eaeaea; border-radius: 6px; flex: 1; min-width: 160px; text-align: center; }
        .stat-label { font-size: 0.85em; color: #666; text-transform: uppercase; }
        .stat-value { font-size: 1.8em; font-weight: bold; margin: 8px 0; color: #0056b3; }
        
        .card-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 20px; }
        .card-header h2 { margin: 0; font-size: 1.4em; }
        .card-body { padding: 10px 0; }
        
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .form-group.full { grid-column: 1 / -1; }
        
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .detail-item { background: #fafafa; padding: 15px; border-radius: 4px; border: 1px solid #f0f0f0; }
        .detail-label { font-size: 0.8em; color: #777; text-transform: uppercase; margin-bottom: 5px; }
        .detail-value { font-size: 1.1em; color: #333; font-weight: bold; }
        .detail-item.full { grid-column: 1 / -1; }
        
        .form-actions { margin-top: 25px; padding-top: 15px; border-top: 1px solid #eee; text-align: right; }
        .form-actions .btn { margin-left: 10px; }
        
        .empty-state { text-align: center; padding: 50px 20px; color: #666; background: #fdfdfd; border: 1px dashed #ccc; border-radius: 6px; }
        
        .is-invalid { border-color: #dc3545; }
        .invalid-feedback { color: #dc3545; font-size: 0.8em; margin-top: 5px; }
    </style>
</head>
<body>

<header>
    <h1>GestiónMed</h1>
    <p>Sistema de Servicios Médicos</p>
</header>

<nav>
    <a href="{{ route('servicios.index') }}" class="{{ request()->routeIs('servicios.index') ? 'active' : '' }}">Lista de Servicios</a>
    <a href="{{ route('servicios.create') }}" class="{{ request()->routeIs('servicios.create') ? 'active' : '' }}">Nuevo Servicio</a>
</nav>

<div class="container">
    <div class="card-header">
        <h2>@yield('page-title', 'Servicios Médicos')</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">❌ {{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>
