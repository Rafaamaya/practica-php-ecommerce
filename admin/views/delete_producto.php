<?php
$id = (int) ($_GET['id'] ?? 0);
$producto = Producto::getPorId($id);
?>

<section class="py-4">

    <?php if ($producto): ?>

        <!-- ===== ENCABEZADO ===== -->
        <header class="inventario__hero rounded-4 p-4 mb-4">
            <p class="inventario__eyebrow text-uppercase mb-2">Panel · Eliminar producto #<?= $producto->getId(); ?></p>
            <h1 class="h2 fw-bold text-white mb-1">¿Eliminar «<?= $producto->getNombre(); ?>»?</h1>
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
                                <li>Se borra el producto <strong><?= $producto->getNombre(); ?></strong>.</li>
                                <li>Se borran sus <strong><?= count($producto->getImagenList()); ?> imágenes</strong> (los archivos y sus datos).</li>
                                <li>Se quitan sus <strong><?= count($producto->getEtiquetaList()); ?> etiquetas</strong> y sus <strong><?= count($producto->getPagoList()); ?> formas de pago</strong>. Las etiquetas y las formas de pago <em>no se borran</em>: siguen disponibles para los demás productos.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- ===== BOTONES ===== -->
                    <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 border-top pt-4">
                        <a href="index.php?content=admin_prodcutos" class="btn btn-light rounded-pill px-4">Cancelar</a>
                        <a href="actions/delete_producto_acc.php?id=<?= $producto->getId(); ?>" class="btn btn-danger rounded-pill px-4">
                            <i class="bi bi-trash3-fill" aria-hidden="true"></i> Sí, eliminar
                        </a>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>

        <header class="inventario__hero rounded-4 p-4 p-lg-5 text-center">
            <p class="inventario__eyebrow text-uppercase mb-2">Panel · Productos</p>
            <h1 class="h2 fw-bold text-white mb-2">Producto no encontrado</h1>
            <p class="text-white-50 mb-4">El producto que buscás <strong class="text-white">no existe o ya fue borrado</strong>.</p>
            <a href="index.php?content=admin_prodcutos" class="btn inventario__btn-agregar rounded-pill px-4">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al inventario
            </a>
        </header>

    <?php endif; ?>

</section>
