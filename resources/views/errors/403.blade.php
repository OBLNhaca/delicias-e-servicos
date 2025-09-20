<!-- resources/views/errors/403.blade.php -->
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>403 - Acesso Negado</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            height: 100vh;
            background-color: #f44336;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
        .container {
            max-width: 500px;
        }
        h1 { font-size: 5rem; margin-bottom: 10px; }
        p { font-size: 1.2rem; margin-bottom: 20px; }
        a {
            display: inline-block;
            padding: 12px 20px;
            background: white;
            color: #f44336;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
        }
        a:hover { background-color: #ffe5e5; }
    </style>
</head>
<body>
    <div class="container">
        <h1>403</h1>
        <p>Você não tem permissão para acessar esta página.</p>
        <a href="{{ url()->previous() }}">Voltar</a>
    </div>
</body>
</html>
