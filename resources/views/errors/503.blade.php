<!-- resources/views/errors/503.blade.php -->
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>503 - Serviço Indisponível</title>
    <style>
        body {
            height: 100vh;
            background-color: #607d8b;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .container {
            max-width: 500px;
            padding: 20px;
        }
        h1 { font-size: 5rem; }
        p { margin: 20px 0; }
        a {
            padding: 12px 20px;
            background: white;
            color: #607d8b;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        a:hover { background: #cfd8dc; }
    </style>
</head>
<body>
    <div class="container">
        <h1>503</h1>
        <p>Estamos em manutenção. Por favor, volte mais tarde.</p>
        <a href="{{ url()->previous() }}">Voltar</a>
    </div>
</body>
</html>
