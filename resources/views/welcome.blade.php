<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - Middleware Demo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            border-radius: 15px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        h1 {
            color: #667eea;
            margin-bottom: 10px;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: all 0.3s;
        }
        .btn:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .info-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🛡️ Demostración de Middleware</h1>
        <p style="color: #666; margin-bottom: 30px;">Proyecto Laravel con control de edad</p>

        @if(session('error'))
            <div class="alert">
                ❌ {{ session('error') }}
            </div>
        @endif

        <div class="info-box">
            <h3 style="color: #667eea; margin-bottom: 10px;">📋 ¿Qué es un Middleware?</h3>
            <p style="margin-bottom: 10px;">Un middleware es una capa que intercepta las peticiones HTTP antes de que lleguen a su destino final.</p>
            <p><strong>Este proyecto usa el middleware "PruebaMiddle"</strong> que verifica la edad del usuario.</p>
        </div>

        <a href="/formulario" class="btn">Acceder al Formulario →</a>
    </div>
</body>
</html>