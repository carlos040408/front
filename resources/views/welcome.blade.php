<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GestiónMed — Sistema de Gestión de Servicios Médicos">
    <title>GestiónMed — Bienvenido</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 40px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h1 {
            color: #0056b3;
            margin-top: 0;
        }
        .tagline {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.5;
        }
        .btn-cta {
            display: inline-block;
            background-color: #0056b3;
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.2s;
        }
        .btn-cta:hover {
            background-color: #004494;
        }
        .footer-note {
            margin-top: 30px;
            font-size: 0.85em;
            color: #999;
        }
    </style>
</head>
<body>

    <div class="card">
        <h1>GestiónMed</h1>
        <p class="tagline">
            Sistema integral de gestión de servicios médicos.<br>
            Administra servicios, tipos, estados y autorizaciones desde un solo lugar.
        </p>

        <a href="{{ route('servicios.index') }}" class="btn-cta">
            Ir al Sistema de Servicios →
        </a>

        <p class="footer-note">GestiónMed © {{ date('Y') }} — Gestión de Servicios Médicos</p>
    </div>

</body>
</html>
