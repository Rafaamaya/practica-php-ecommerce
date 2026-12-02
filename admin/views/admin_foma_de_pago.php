<?php
// TODO: mostrar un cartel según el ?status= que llega en la URL:
// success (add, edit y delete_foma_de_pago_acc.php lo mandan cuando la operación salió bien)
// y notfound (delete_foma_de_pago_acc.php lo manda si la forma de pago no existe)
$formasPago = FormaPago::getTodas();
?>

<section class="py-4">

    <!-- ===== ENCABEZADO (mismo estilo que el resto del panel) ===== -->
    <header class="inventario__hero rounded-4 p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <p class="inventario__eyebrow text-uppercase mb-2">Panel · Opciones de pago</p>
                <h1 class="display-6 fw-bold text-white mb-2">Administración de Opciones de pago</h1>
                <p class="text-white-50 mb-0">Acá se cargan las <strong class="text-white">opciones de pago disponibles</strong>. La descripción de cada una se escribe en cada producto.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <p class="inventario__contador mb-1"><?= count($formasPago); ?></p>
                <p class="text-white-50 small text-uppercase mb-3"><em>formas de pago</em></p>
                <a href="index.php?content=add_foma_de_pago" class="btn inventario__btn-agregar rounded-pill px-4">
                    <i class="bi bi-plus-circle-fill" aria-hidden="true"></i> Agregar forma de pago
                </a>
            </div>
        </div>
    </header>

    <!-- ===== LISTADO: cada fila se ve como una tarjeta flotante ===== -->
    <table class="inventario__tabla w-100">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Forma de pago</th>
                <th scope="col" class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($formasPago as $formaPago): ?>
                <tr class="inventario__fila">
                    <td class="inventario__id">#<?= $formaPago->getId(); ?></td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <span class="inventario__ficha-icono"><i class="bi bi-credit-card-2-front-fill" aria-hidden="true"></i></span>
                            <span class="fw-bold"><?= $formaPago->getTitulo(); ?></span>
                        </div>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="index.php?content=edit_foma_de_pago&id=<?= $formaPago->getId(); ?>"
                            class="inventario__accion inventario__accion--editar" title="Editar"
                            aria-label="Editar <?= $formaPago->getTitulo(); ?>">
                            <i class="bi bi-pencil" aria-hidden="true"></i>
                        </a>
                        <a href="index.php?content=delete_foma_de_pago&id=<?= $formaPago->getId(); ?>"
                            class="inventario__accion inventario__accion--eliminar" title="Eliminar"
                            aria-label="Eliminar <?= $formaPago->getTitulo(); ?>">
                            <i class="bi bi-trash3" aria-hidden="true"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
