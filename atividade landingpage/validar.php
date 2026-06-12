<?php
session_start();

$emailCorreto = "marcoPedrin@gmail.com" || "marcopedrin@gmail.com";
$senhaCorreta = "6742";

$email = $_POST['email'];
$senha = $_POST['senha'];

if($email == $emailCorreto && $senha == $senhaCorreta){

    $_SESSION['usuario'] = "Administrador";

    $_SESSION['data_login'] = date("d/m/Y");

    $_SESSION['hora_login'] = date("H:i:s");

    $_SESSION['tempo_login'] = time();

    header("Location: index.php");
    exit();
}

echo "Login inválido";

?>