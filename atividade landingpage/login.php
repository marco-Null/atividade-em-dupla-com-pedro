<?php
session_start();

if(isset($_SESSION['usuario'])){
    header("Location: index.php");
    exit();
}
?>

<html lang="pt-br">
    <head>

<title>Login - Nike Store</title>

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
        width: 400px;
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
    }

    .logo {
        width: 140px;
        height: auto;
        object-fit: cover;
        display: block;
        margin: 0 auto 25px auto;
        margin-bottom: 15px;
    }
    
</style>
</head>
<body>
<div class="card">
    <div class="card-body">

        <form action="validar.php" method="POST">

            <img src="imagem/nike-logo.png" class="logo">

            <h3 class="text-center mb-4">
                Nike Store
            </h3>

            <input
                type="email"
                name="email"
                class="form-control mb-3"
                placeholder="Email">

            <input
                type="password"
                name="senha"
                class="form-control mb-3"
                placeholder="Senha">

            <button type="submit" class="btn btn-danger btn-block">Entrar</button>

        </form>

    </div>
</div>

</body>
</html>