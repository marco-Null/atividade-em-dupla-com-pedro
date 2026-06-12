<?php
require_once("proteger.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Produto</title>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

<style>

body{
    background:#f5f5f5;
    font-family:Arial, sans-serif;

    min-height:100vh;
    display:flex;
    flex-direction:column;
}

.container{
    flex: 1;
}

.produto{
    margin-top:60px;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

.produto img{
    width:100%;
    max-width:400px;
}

.preco{
    color:#cc0000;
    font-weight:bold;
}


        .header:last-of-type {
            padding: 20px;
            font-size: 14px;
            background: #111;
        }

        
        .header{
    background: linear-gradient(135deg, #ff0000, #cc0000);
    color:white;
    padding:20px;
    text-align:center;
    letter-spacing:1px;
}

</style>
</head>

<body>
<div class="container">
    <div class="produto">
        <div class="row">
            <div class="col-md-6 text-center">
                <img src="imagem/nike-bone.png">
            </div>
            <div class="col-md-6">

                <h2>Boné Nike Vermelho</h2>

                <h3 class="preco">
                    R$ 59,90
                </h3>
                <p>
                    Boné Nike vermelho com design moderno e ajuste confortável. Produzido com materiais resistentes, oferece proteção contra o sol e um visual esportivo, sendo ideal para uso diário e atividades ao ar livre.
                </p>
                <button class="btn btn-danger">
                    Comprar
                </button>

                <a href="index.php"
                class="btn btn-secondary">
                    Voltar para Loja
                </a>
            </div>
        </div>
    </div>
</div>

<p>
Usuário: <?php echo $_SESSION['usuario']; ?>
</p>


    <div class="header">
        <p>© 2026 - NinjaKiwi Store</p>
    </div>
</body>
</html>