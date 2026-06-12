<?php
    require_once("proteger.php");
?>

<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>NinjaKiwi Store</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

    <style>
        body {
            background: linear-gradient(to bottom, #ffffff, #f5f5f5);
            font-family: Arial, sans-serif;
            padding-top: 70px;
        }

        .navbar {
            border-bottom: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            padding: 60px 20px;
            text-align: center;
            letter-spacing: 1px;
        }

        .section {
            padding: 40px 0;
        }

        .card {
            margin-bottom: 20px;
            border: none;
            border-radius: 12px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        }

        .card img {
            height: 200px;
            object-fit: contain;
            padding: 15px;
        }

        .buy-button {
            background: linear-gradient(135deg, #ff0000, #cc0000);
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }

        .buy-button:hover {
            background: linear-gradient(135deg, #cc0000, #990000);
            transform: scale(1.05);
        }

        .section h5 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .section p {
            color: #555;
        }

        .header:last-of-type {
            padding: 20px;
            font-size: 14px;
            background: #111;
        }
    </style>
</head>
<body>

<div class="alert alert-light text-center">

    Usuário:
    <?php echo $_SESSION['usuario']; ?>

    |

    Login:
    <?php echo $_SESSION['data_login']; ?>

    às

    <?php echo $_SESSION['hora_login']; ?>

</div>


    <nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
        <a class="navbar-brand" href="#">
            <img src="imagem/nike-logo.png" height="40">
            Nike store
        </a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="produto.php">Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="sobre.php">Sobre</a>
                </li>
            </ul>
        </div>
    </nav>
    <div class="header">
        <h2>Coleção de Produtos</h2>
        <p>Personalize e compre produtos do seu jogo favorito!</p>
    </div>
    <div class="container section">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <img src="imagem/nike-bone.png">
                    <div class="card-body">
                        <h5>Boné Nike Vermelho</h5>
                        <p>R$ 59,90</p>
                        <a href="produto.php" class="btn buy-button btn-dark">Ver produto</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="imagem/nike-camisa.png">
                    <div class="card-body">
                        <h5>Camisa Nike Vermelha</h5>
                        <p>R$ 89,90</p>
                        <a href="produto.php" class="btn buy-button btn-dark">Ver produto</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <img src="imagem/nike-tenis.png">
                    <div class="card-body">
                        <h5>Tenis Nike Vermelho e Preto</h5>
                        <p>R$ 300,90</p>
                        <a href="produto.php" class="btn buy-button btn-dark">Ver produto</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container section">
        <div class="row text-center">
            <div class="col-md-4">
                <h5>Conforto</h5>
                <p>Ideal para o dia a dia</p>
            </div>
            <div class="col-md-4">
                <h5>Estilo</h5>
                <p>Combina com qualquer look</p>
            </div>
            <div class="col-md-4">
                <h5>Durabilidade</h5>
                <p>Material resistente</p>
            </div>
        </div>
    </div>
    <div class="header">
        <p>© 2026 - NinjaKiwi Store</p>
    </div>
</body>
</html>