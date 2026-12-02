<?php

require_once __DIR__ . "/../../functions/autoload.php";

$id = (int) ($_GET['id'] ?? 0);

$unProducto = Producto::getPorId($id);

if ($unProducto) {
    $unProducto->deleteProducto();
    header("Location: ../index.php?content=admin_prodcutos&status=success");
} else {
    header("Location: ../index.php?content=admin_prodcutos&status=notfound");
}
