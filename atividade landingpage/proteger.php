<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$tempoMaximo = 180; // 3 minutos do tempo do site

if(time() - $_SESSION['tempo_login'] > $tempoMaximo){

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

$_SESSION['tempo_login'] = time();

?>