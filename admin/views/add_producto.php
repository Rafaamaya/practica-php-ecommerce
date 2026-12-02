<?php
// TODO: mostrar un aviso cuando llega ?status=error_imagen en la URL
// (add_producto_acc.php lo manda si no se pudo guardar alguna imagen; el producto no se crea)
$etiquetas = Etiqueta::getTodas();
$formasPago = FormaPago::getTodas();
?>

<section class="py-4">

    <!-- ===== ENCABEZADO (mismo estilo que el inventario) ===== -->
    <header class="inventario__hero rounded-4 p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="inventario__eyebrow text-uppercase mb-2">Panel · Nuevo producto</p>
                <h1 class="h2 fw-bold text-white mb-1">Agregar un producto</h1>
                <p class="text-white-50 mb-0">Completá los datos de la figura. Los campos con <strong class="text-white">*</strong> son obligatorios.</p>
            </div>
            <a href="index.php?content=admin_prodcutos" class="btn btn-outline-light rounded-pill px-4">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver al inventario
            </a>
        </div>
    </header>

    <!-- enctype multipart/form-data: hace falta para poder enviar archivos (las imágenes) -->
    <form action="actions/add_producto_acc.php" method="post" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">

        <!-- ===== 1. DATOS PRINCIPALES ===== -->
        <fieldset class="mb-4">
            <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-tag-fill" aria-hidden="true"></i></span> Datos principales</legend>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" placeholder="Ej: Charizard" required>
                </div>
                <div class="col-md-4">
                    <label for="edicion" class="form-label">Edición *</label>
                    <input type="text" class="form-control" id="edicion" name="edicion" maxlength="50" placeholder="Ej: Edición limitada" required>
                </div>
                <div class="col-md-4">
                    <label for="precio" class="form-label">Precio *</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input type="number" class="form-control" id="precio" name="precio" min="0" step="0.01" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="altura_cm" class="form-label">Altura *</label>
                    <div class="input-group">
                        <input type="number" class="form-control" id="altura_cm" name="altura_cm" min="0" step="0.1" placeholder="0.0" required>
                        <span class="input-group-text">cm</span>
                    </div>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" id="base_incluida" name="base_incluida" value="1">
                        <label class="form-check-label" for="base_incluida">Incluye base</label>
                    </div>
                </div>
                <div class="col-12">
                    <label for="acabado" class="form-label">Acabado *</label>
                    <input type="text" class="form-control" id="acabado" name="acabado" maxlength="150" placeholder="Ej: Pintura acrílica con detalles metalizados" required>
                </div>
            </div>
        </fieldset>

        <!-- ===== 2. DESCRIPCIONES ===== -->
        <fieldset class="mb-4">
            <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-card-text" aria-hidden="true"></i></span> Descripciones</legend>
            <div class="row g-3">
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción corta *</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="2" maxlength="500" placeholder="Se muestra en la tarjeta del catálogo" required></textarea>
                </div>
                <div class="col-12">
                    <label for="descripcion_extendida" class="form-label">Descripción extendida *</label>
                    <textarea class="form-control" id="descripcion_extendida" name="descripcion_extendida" rows="5" placeholder="Se muestra en el detalle del producto" required></textarea>
                </div>
            </div>
        </fieldset>

        <!-- ===== 3. ETIQUETAS (relación muchos a muchos) ===== -->
        <fieldset class="mb-4">
            <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-bookmarks-fill" aria-hidden="true"></i></span> Etiquetas</legend>
            <p class="small text-secondary">Podés elegir <strong>una, varias o ninguna</strong>.</p>
            <!-- name="etiquetas[]": los corchetes hacen que PHP reciba un array con los id elegidos -->
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($etiquetas as $etiqueta): ?>
                    <input
                        type="checkbox"
                        class="btn-check"
                        id="etiqueta_<?= $etiqueta->getId(); ?>"
                        name="etiquetas[]"
                        value="<?= $etiqueta->getId(); ?>">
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
            <p class="small text-secondary">Tildá las que acepta este producto y escribí <strong>cómo aplica cada una</strong> (se muestra en el <em>detalle del producto</em>).</p>
            <!-- name="pagos[]" trae los id tildados; name="descripcion_pago[id]" usa el id como clave,
                 así en el action se busca la descripción de cada forma de pago con $_POST['descripcion_pago'][$id] -->
            <div class="row g-3">
                <?php foreach ($formasPago as $formaPago): ?>
                    <div class="col-md-4">
                        <div class="pago-opcion h-100">
                            <input
                                type="checkbox"
                                class="form-check-input pago-check"
                                id="pago_<?= $formaPago->getId(); ?>"
                                name="pagos[]"
                                value="<?= $formaPago->getId(); ?>">
                            <label
                                class="form-check-label fw-bold"
                                for="pago_<?= $formaPago->getId(); ?>">
                                <?= $formaPago->getTitulo(); ?>
                            </label>
                            <!-- Oculto con CSS hasta que se tilda el checkbox (selector :checked ~) -->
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
                                    placeholder="Ej: Hasta 3 cuotas sin interés según el banco"></textarea>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <!-- TODO: en el action, si una forma de pago está tildada y su descripción vino vacía, no guardar y avisar (la columna es NOT NULL) -->
        </fieldset>

        <!-- ===== 5. IMÁGENES (relación uno a muchos) ===== -->
        <!-- Tres campos separados (máximo 3 fotos por producto): así queda claro cuál es la portada
             y cada archivo sabe a qué carpeta va y con qué orden se guarda -->
        <fieldset class="mb-4">
            <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-images" aria-hidden="true"></i></span> Imágenes</legend>
            <p class="small text-secondary">La <strong>portada es obligatoria</strong>; las fotos de galería son opcionales y se ven en el <em>detalle del producto</em>.</p>
            <div class="row g-3">

                <!-- Portada: orden 1, se guarda en img/productos -->
                <div class="col-md-4">
                    <div class="foto-campo foto-campo--portada h-100">
                        <span class="foto-campo__numero">1</span>
                        <label
                            for="portada"
                            class="form-label fw-bold">
                            Portada *
                        </label>
                        <p class="small text-secondary mb-2">Se muestra en el <em>catálogo</em> y en el inventario.</p>
                        <input
                            type="file"
                            class="form-control form-control-sm"
                            id="portada"
                            name="portada"
                            accept="image/*"
                            required>
                    </div>
                </div>

                <!-- Galería 1: orden 2, se guarda en img/detalle -->
                <div class="col-md-4">
                    <div class="foto-campo h-100">
                        <span class="foto-campo__numero">2</span>
                        <label
                            for="galeria_1"
                            class="form-label fw-bold">
                            Galería 1
                        </label>
                        <p class="small text-secondary mb-2">Un <em>detalle</em> de la figura.</p>
                        <input
                            type="file"
                            class="form-control form-control-sm"
                            id="galeria_1"
                            name="galeria_1"
                            accept="image/*">
                    </div>
                </div>

                <!-- Galería 2: orden 3, se guarda en img/detalle -->
                <div class="col-md-4">
                    <div class="foto-campo h-100">
                        <span class="foto-campo__numero">3</span>
                        <label
                            for="galeria_2"
                            class="form-label fw-bold">
                            Galería 2
                        </label>
                        <p class="small text-secondary mb-2">Otra <em>vista</em> de la figura.</p>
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
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Guardar producto
            </button>
        </div>
    </form>
</section>