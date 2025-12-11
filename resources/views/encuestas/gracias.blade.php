{{-- resources/views/encuestas/gracias.blade.php --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias!</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: blue; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { background: white; border-radius: 12px; padding: 60px 40px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.2); max-width: 500px; }
        .logo { color: blue; font-size: 32px; font-weight: bold; margin-bottom: 20px; }
        h1 { color: #2c3e50; margin-bottom: 15px; font-size: 32px; }
        p { color: #666; font-size: 18px; line-height: 1.6; }
        .checkmark { width: 80px; height: 80px; border-radius: 50%; background: #27ae60; margin: 0 auto 30px; display: flex; align-items: center; justify-content: center; }
        .checkmark::before { content: "✓"; color: white; font-size: 48px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo">InsightPro</div>
        <div class="checkmark"></div>
        <h1>¡Gracias por tu participación!</h1>
        <p>Tus respuestas han sido registradas exitosamente.</p>
    </div>
</body>