<?php
$id = (int) ($_GET['id'] ?? 0);
$producto = Producto::getPorId($id);
$etiquetas = Etiqueta::getTodas();
$formasPago = FormaPago::getTodas();
$etiquetasDelProducto = [];
$descripcionesDelProducto = [];
$imagenesDelProducto = [];


// TODO: mostrar un aviso cuando llega ?status=error_imagen en la URL
// (edit_producto_acc.php lo va a mandar si no se pudo guardar alguna imagen nueva)

if ($producto) {
    // Ids de las etiquetas que ya tiene el producto: con in_array() se marca cada checkbox
    foreach ($producto->getEtiquetaList() as $etiqueta) {
        $etiquetasDelProducto[] = $etiqueta->getId();
    }

    // Formas de pago que ya tiene, con su descripción: [id => descripción]
    // (mismo formato que descripcion_pago[id] del formulario)
    foreach ($producto->getPagoList() as $pago) {
        $descripcionesDelProducto[$pago->getId()] = $pago->getDescripcion();
    }

    // Imágenes que ya tiene, con el orden como clave: [1 => portada, 2 => galería 1, 3 => galería 2]
    // (por orden y no por posición, porque puede faltar alguna de la galería)
    foreach ($producto->getImagenList() as $imagen) {
        $imagenesDelProducto[$imagen->getOrden()] = $imagen;
    }
}
?>

<section class="py-4">

    <?php if ($producto): ?>

        <!-- ===== ENCABEZADO (mismo estilo que el inventario) ===== -->
        <header class="inventario__hero rounded-4 p-4 mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <p class="inventario__eyebrow text-uppercase mb-2">Panel · Editar producto #<?= $producto->getId(); ?></p>
                    <h1 class="h2 fw-bold text-white mb-1">Editar «<?= $producto->getNombre(); ?>»</h1>
                    <p class="text-white-50 mb-0">Cambiá lo que necesites. Los campos con <strong class="text-white">*</strong> son obligatorios.</p>
                </div>
                <a href="index.php?content=admin_prodcutos" class="btn btn-outline-light rounded-pill px-4">
                    <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al inventario
                </a>
            </div>
        </header>

        <!-- enctype multipart/form-data: hace falta para poder enviar archivos (las imágenes nuevas) -->
        <form action="actions/edit_producto_acc.php" method="post" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">

            <!-- El id viaja oculto: el action lo necesita para saber qué producto actualizar -->
            <input type="hidden" name="id" value="<?= $producto->getId(); ?>">

            <!-- ===== 1. DATOS PRINCIPALES ===== -->
            <fieldset class="mb-4">
                <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-tag-fill" aria-hidden="true"></i></span> Datos principales</legend>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" value="<?= $producto->getNombre(); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="edicion" class="form-label">Edición *</label>
                        <input type="text" class="form-control" id="edicion" name="edicion" maxlength="50" value="<?= $producto->getEdicion(); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="precio" class="form-label">Precio *</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" id="precio" name="precio" min="0" step="0.01" value="<?= $producto->getPrecio(); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label for="altura_cm" class="form-label">Altura *</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="altura_cm" name="altura_cm" min="0" step="0.1" value="<?= $producto->getAlturaCm(); ?>" required>
                            <span class="input-group-text">cm</span>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="base_incluida" name="base_incluida" value="1" <?= $producto->getBaseIncluida() === 1 ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="base_incluida">Incluye base</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="acabado" class="form-label">Acabado *</label>
                        <input type="text" class="form-control" id="acabado" name="acabado" maxlength="150" value="<?= $producto->getAcabado(); ?>" required>
                    </div>
                </div>
            </fieldset>

            <!-- ===== 2. DESCRIPCIONES ===== -->
            <!-- El contenido va pegado a <textarea> y </textarea>, en la misma línea: si no, los espacios y saltos se guardan como parte del texto -->
            <fieldset class="mb-4">
                <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-card-text" aria-hidden="true"></i></span> Descripciones</legend>
                <div class="row g-3">
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción corta *</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="2" maxlength="500" required><?= $producto->getDescripcion(); ?></textarea>
                    </div>
                    <div class="col-12">
                        <label for="descripcion_extendida" class="form-label">Descripción extendida *</label>
                        <textarea class="form-control" id="descripcion_extendida" name="descripcion_extendida" rows="5" required><?= $producto->getDescripcionExtendida(); ?></textarea>
                    </div>
                </div>
            </fieldset>

            <!-- ===== 3. ETIQUETAS (relación muchos a muchos) ===== -->
            <fieldset class="mb-4">
                <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-bookmarks-fill" aria-hidden="true"></i></span> Etiquetas</legend>
                <p class="small text-secondary">Podés elegir <strong>una, varias o ninguna</strong>. Vienen marcadas las que el producto ya tiene.</p>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($etiquetas as $etiqueta): ?>
                        <input
                            type="checkbox"
                            class="btn-check"
                            id="etiqueta_<?= $etiqueta->getId(); ?>"
                            name="etiquetas[]"
                            value="<?= $etiqueta->getId(); ?>"
                            <?= in_array($etiqueta->getId(), $etiquetasDelProducto) ? 'checked' : ''; ?>>
                        <label
                            class="btn btn-outline-<?= $etiqueta->getTipo(); ?> btn-sm rounded-pill px-3"
                            for="etiqueta_<?= $etiqueta->getId(); ?>">
                            <?= $etiqueta->getNombre(); ?>
                        </label>
                    <?php endforeach; ?>
                </div>
            </fieldset>

            <!-- ===== 4. FORMAS DE PAGO (muchos a muchos, con una descripción propia por producto) ===== -->
            <fieldset class="mb-4">
                <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-credit-card-2-front-fill" aria-hidden="true"></i></span> Formas de pago</legend>
                <p class="small text-secondary">Vienen tildadas las que el producto ya acepta, con su descripción. Podés cambiarlas, sumar o sacar.</p>
                <!-- Mismos name que en el alta: pagos[] trae los id tildados y descripcion_pago[id] la descripción de cada uno -->
                <div class="row g-3">
                    <?php foreach ($formasPago as $formaPago): ?>
                        <div class="col-md-4">
                            <div class="pago-opcion h-100">
                                <input
                                    type="checkbox"
                                    class="form-check-input pago-check"
                                    id="pago_<?= $formaPago->getId(); ?>"
                                    name="pagos[]"
                                    value="<?= $formaPago->getId(); ?>"
                                    <?= isset($descripcionesDelProducto[$formaPago->getId()]) ? 'checked' : ''; ?>>
                                <label
                                    class="form-check-label fw-bold"
                                    for="pago_<?= $formaPago->getId(); ?>">
                                    <?= $formaPago->getTitulo(); ?>
                                </label>
                                <!-- Oculto con CSS hasta que se tilda el checkbox (selector :checked ~): si ya viene tildado, se ve de entrada -->
                                <div class="pago-descripcion">
                                    <label
                                        for="descripcion_pago_<?= $formaPago->getId(); ?>"
                                        class="form-label small text-secondary">
                                        Descripción para este producto
                                    </label>
                                    <textarea
                                        class="form-control form-control-sm"
                                        id="descripcion_pago_<?= $formaPago->getId(); ?>"
                                        name="descripcion_pago[<?= $formaPago->getId(); ?>]"
                                        rows="2"
                                        maxlength="255"
                                        placeholder="Ej: Hasta 3 cuotas sin interés según el banco"><?= $descripcionesDelProducto[$formaPago->getId()] ?? ''; ?></textarea>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- TODO: en el action, si una forma de pago está tildada y su descripción vino vacía, no guardar y avisar (la columna es NOT NULL) -->
            </fieldset>

            <!-- ===== 5. IMÁGENES (relación uno a muchos) ===== -->
            <!-- Se muestra la foto actual de cada lugar. Elegir un archivo la reemplaza; si no se elige nada, queda la que está.
                 Por eso acá ningún campo es obligatorio (ni siquiera la portada: ya tiene una) -->
            <fieldset class="mb-4">
                <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-images" aria-hidden="true"></i></span> Imágenes</legend>
                <p class="small text-secondary">Elegí un archivo solo en las fotos que quieras <strong>reemplazar</strong>. Las demás quedan como están.</p>
                <div class="row g-3">

                    <!-- Portada: orden 1, está en img/productos -->
                    <div class="col-md-4">
                        <div class="foto-campo foto-campo--portada h-100">
                            <span class="foto-campo__numero">1</span>
                            <p class="form-label fw-bold">Portada</p>
                            <?php if (isset($imagenesDelProducto[1])): ?>
                                <img src="../img/productos/<?= $imagenesDelProducto[1]->getRuta(); ?>"
                                    class="foto-campo__actual mb-3" alt="<?= $imagenesDelProducto[1]->getAlt(); ?>">
                            <?php else: ?>
                                <div class="foto-campo__vacia mb-3">Sin foto</div>
                            <?php endif; ?>
                            <label for="portada" class="form-label small text-secondary">Reemplazar por</label>
                            <input
                                type="file"
                                class="form-control form-control-sm"
                                id="portada"
                                name="portada"
                                accept="image/*">
                        </div>
                    </div>

                    <!-- Galería 1: orden 2, está en img/detalle -->
                    <div class="col-md-4">
                        <div class="foto-campo h-100">
                            <span class="foto-campo__numero">2</span>
                            <p class="form-label fw-bold">Galería 1</p>
                            <?php if (isset($imagenesDelProducto[2])): ?>
                                <img src="../img/detalle/<?= $imagenesDelProducto[2]->getRuta(); ?>"
                                    class="foto-campo__actual mb-3" alt="<?= $imagenesDelProducto[2]->getAlt(); ?>">
                            <?php else: ?>
                                <div class="foto-campo__vacia mb-3">Sin foto</div>
                            <?php endif; ?>
                            <label for="galeria_1" class="form-label small text-secondary">Reemplazar por</label>
                            <input
                                type="file"
                                class="form-control form-control-sm"
                                id="galeria_1"
                                name="galeria_1"
                                accept="image/*">
                        </div>
                    </div>

                    <!-- Galería 2: orden 3, está en img/detalle -->
                    <div class="col-md-4">
                        <div class="foto-campo h-100">
                            <span class="foto-campo__numero">3</span>
                            <p class="form-label fw-bold">Galería 2</p>
                            <?php if (isset($imagenesDelProducto[3])): ?>
                                <img src="../img/detalle/<?= $imagenesDelProducto[3]->getRuta(); ?>"
                                    class="foto-campo__actual mb-3" alt="<?= $imagenesDelProducto[3]->getAlt(); ?>">
                            <?php else: ?>
                                <div class="foto-campo__vacia mb-3">Sin foto</div>
                            <?php endif; ?>
                            <label for="galeria_2" class="form-label small text-secondary">Reemplazar por</label>
                            <input
                                type="file"
                                class="form-control form-control-sm"
                                id="galeria_2"
                                name="galeria_2"
                                accept="image/*">
                        </div>
                    </div>

                </div>
            </fieldset>

            <!-- ===== BOTONES ===== -->
            <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 border-top pt-4">
                <a href="index.php?content=admin_prodcutos" class="btn btn-light rounded-pill px-4">Cancelar</a>
                <button type="submit" class="btn inventario__btn-agregar rounded-pill px-4">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Guardar cambios
                </button>
            </div>
        </form>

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
