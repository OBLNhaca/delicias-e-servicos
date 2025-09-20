<!-- resources/views/errors/404.blade.php -->
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>404 - Página não encontrada</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            background-color: #2196f3;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .container {
            max-width: 500px;
        }

        h1 {
            font-size: 5rem;
            margin-bottom: 10px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            padding: 12px 20px;
            background-color: white;
            color: #2196f3;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        a:hover {
            background-color: #d0eaff;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>A página que procuras não foi encontrada.<br>Verifica o endereço e tenta novamente.</p>
        <a href="{{ url()->previous() }}">Voltar</a>
    </div>
</body>
</html>
