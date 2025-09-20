<!-- resources/views/errors/419.blade.php -->
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>419 - Sessão Expirada</title>
    <style>
        body {
            height: 100vh;
            background-color: #ff9800;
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
            color: #ff9800;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        a:hover { background: #ffe0b2; }
    </style>
</head>
<body>
    <div class="container">
        <h1>419</h1>
        <p>Sessão expirada. Atualize a página e tente novamente.</p>
        <a href="{{ url()->previous() }}">Voltar</a>
    </div>
</body>
</html>
