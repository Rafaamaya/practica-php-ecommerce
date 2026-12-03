<?php

require_once __DIR__ . "/../../functions/autoload.php";

$postData = $_POST;


$origen = $postData['origen'] ?? 'panel';

if ($origen === 'tienda') {
    $paginaLogin = "../../index.php?content=login";   // login de la tienda
} else {
    $paginaLogin = "../index.php?content=login";      // login del panel
}


if (empty($_POST)) {
    // Entraron al action sin mandar el formulario: se los manda al login
    header("Location: $paginaLogin");
} else {
    $login = Autenticacion::iniciarSesion($postData['email'], $postData['password']);

    if ($login) {
        if ($login === 'usuario') {
            header("Location: ../../index.php");
        } else {
            header("Location: ../index.php?content=dashboard");
        }
    } else {
        header("Location: $paginaLogin");
    }
}