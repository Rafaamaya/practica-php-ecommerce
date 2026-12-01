<?php

require_once __DIR__ . "/../../functions/autoload.php";

$id = (int) ($_GET['id'] ?? 0);

$unaFormaPago = FormaPago::getPorId($id);

if ($unaFormaPago && FormaPago::tieneProductos($id)) {
    // Está asignada a productos: no se borra (la FK es RESTRICT). Se vuelve a la confirmación, que explica por qué
    header("Location: ../index.php?content=delete_foma_de_pago&id=" . $id);
} elseif ($unaFormaPago) {
    $unaFormaPago->deleteFormaPago();
    header("Location: ../index.php?content=admin_foma_de_pago&status=success");
} else {
    header("Location: ../index.php?content=admin_foma_de_pago&status=notfound");
}