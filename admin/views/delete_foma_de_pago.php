<?php
// Página de confirmación: el borrado real lo hace el action, recién cuando el usuario confirma
$id = (int) ($_GET['id'] ?? 0);
$formaPago = FormaPago::getPorId($id);
?>

<section class="py-4">

    <?php if ($formaPago): ?>

        <!-- ===== ENCABEZADO ===== -->
        <header class="inventario__hero rounded-4 p-4 mb-4">
            <p class="inventario__eyebrow text-uppercase mb-2">Panel · Eliminar opción de pago #<?= $formaPago->getId(); ?></p>
            <h1 class="h2 fw-bold text-white mb-1">¿Eliminar «<?= $formaPago->getTitulo(); ?>»?</h1>
            <p class="text-white-50 mb-0">Esta acción <strong class="text-white">no se puede deshacer</strong>.</p>
        </header>

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">

                    <div class="confirmar-borrado d-flex gap-3 mb-4">
                        <span class="confirmar-borrado__icono"><i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i></span>
                        <div>
                            <h2 class="h5 fw-bold mb-2">Qué va a pasar</h2>
                            <ul class="mb-0">
                                <li>Se borra la opción de pago <strong><?= $formaPago->getTitulo(); ?></strong>.</li>
                                <li>Se quita de <strong>todos los productos</strong> que la tengan, junto con la descripción que tenía en cada uno.</li>
                                <li>Los productos <em>no se borran</em>: solo dejan de mostrar esta opción de pago.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- ===== BOTONES ===== -->
                    <!-- TODO: crear actions/delete_foma_de_pago_acc.php que haga los DELETE (hoy ese archivo no existe).
                         Igual que deleteEtiqueta(): primero DELETE en producto_pagos y después en formas_pago (la FK es RESTRICT) -->
                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 border-top pt-4">
                        <a href="index.php?content=admin_foma_de_pago" class="btn btn-light rounded-pill px-4">Cancelar</a>
                        <a href="actions/delete_foma_de_pago_acc.php?id=<?= $formaPago->getId(); ?>" class="btn btn-danger rounded-pill px-4">
                            <i class="bi bi-trash3-fill" aria-hidden="true"></i> Sí, eliminar
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>

        <header class="inventario__hero rounded-4 p-4 p-lg-5 text-center">
            <p class="inventario__eyebrow text-uppercase mb-2">Panel · Opciones de pago</p>
            <h1 class="h2 fw-bold text-white mb-2">Forma de pago no encontrada</h1>
            <p class="text-white-50 mb-4">La forma de pago que buscás <strong class="text-white">no existe o ya fue borrada</strong>.</p>
            <a href="index.php?content=admin_foma_de_pago" class="btn inventario__btn-agregar rounded-pill px-4">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a opciones de pago
            </a>
        </header>

    <?php endif; ?>

</section>
