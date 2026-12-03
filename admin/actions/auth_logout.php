<?php

require_once __DIR__ . "/../../functions/autoload.php";
$admin = $_GET['admin'] ?? false;



Autenticacion::cerrarSesion();

if ($admin) {
    header("Location: ../index.php?content=login");
} else {
    header("Location: ../../index.php?content=login");
}
