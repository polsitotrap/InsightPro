{{-- resources/views/auth/register.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - InsightPro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background:blue; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            padding: 20px;
        }
        .container { max-width: 450px; width: 100%; }
        .card { 
            background: white; 
            border-radius: 12px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
        }
        .logo { 
            text-align: center; 
            color: blue; 
            font-size: 32px; 
            font-weight: bold; 
            margin-bottom: 30px; 
        }
        h1 { 
            color: #2c3e50; 
            margin-bottom: 30px; 
            text-align: center;
            font-size: 24px;
        }
        .form-group { margin-bottom: 20px; }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #2c3e50;
        }
        .form-control { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #e0e0e0; 
            border-radius: 6px; 
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-control:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn { 
            width: 100%; 
            padding: 12px; 
            background: blue; 
            color: white; 
            border: none; 
            border-radius: 6px; 
            font-size: 16px; 
            font-weight: bold; 
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn:hover { background: #5568d3; }
        .alert { 
            padding: 12px; 
            border-radius: 6px; 
            margin-bottom: 20px; 
        }
        .alert-danger { 
            background: #f8d7da; 
            color: #721c24; 
            border: 1px solid #f5c6cb; 
        }
        .text-center { text-align: center; margin-top: 20px; }
        .text-center a { color: blue; text-decoration: none; }
        .text-center a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="logo">✓ InsightPro</div>
            <h1>Registro de empresa</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nombre de la empresa</label>
                    <input id="name" type="text" name="name" class="form-control" 
                           value="{{ old('name') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" class="form-control" 
                           value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" name="password" 
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input id="password_confirmation" type="password" 
                           name="password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn">Registrarse</button>
            </form>

            <div class="text-center">
                <a href="{{ route('login') }}">¿Ya tienes cuenta? Inicia sesión</a>
            </div>
        </div>
    </div>
</body>
</html>