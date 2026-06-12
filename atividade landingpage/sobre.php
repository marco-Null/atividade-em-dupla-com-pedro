<?php
require_once("proteger.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Site</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }


        .card {
            width: 550px;
            padding: 30px;
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }
    </style>

</head>

<body>
    <div class="card">
        <h1 class="text-center mb-4">Sobre a Nike Store</h1>

        <p class="text-center mb-0">
            Loja especializada em produtos Nike.
        </p>

        <p class="text-center mb-4">
            Usuário: <?php echo $_SESSION['usuario']; ?>
        </p>

        <div class="btn-group" role="group" aria-label="Basic outlined example"></div>
        <a href="index.php" class="btn btn-outline-dark mb-3">Inicio</a>
        <a href="produto.php" class="btn btn-outline-dark mb-3">Produto</a>
        <a href="logout.php" class="btn btn-dark ">Logout</a>
    </div>

    </div>

</body>

</html>