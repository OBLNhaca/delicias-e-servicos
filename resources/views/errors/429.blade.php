<!-- resources/views/errors/429.blade.php -->
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>429 - Muitas Requisições</title>
    <style>
        body {
            height: 100vh;
            background-color: #9c27b0;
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
            color: #9c27b0;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        a:hover { background: #f3e5f5; }
    </style>
</head>
<body>
    <div class="container">
        <h1>429</h1>
        <p>Você está fazendo muitas requisições. Por favor, espere um pouco.</p>
        <a href="{{ url()->previous() }}">Voltar</a>
    </div>
</body>
</html>
