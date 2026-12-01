<?php

require_once __DIR__ . "/../../functions/autoload.php";

$informacion = $_POST;


if (empty($_POST)) {
    header("Location: ../index.php?content=admin_foma_de_pago");
} else {

    FormaPago::updateFormaPago($informacion['id'], $informacion['titulo']);
    header("Location: ../index.php?content=admin_foma_de_pago&status=success");
}
