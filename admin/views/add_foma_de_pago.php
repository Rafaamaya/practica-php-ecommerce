<section class="py-4">

    <!-- ===== ENCABEZADO (mismo estilo que el resto del panel) ===== -->
    <header class="inventario__hero rounded-4 p-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="inventario__eyebrow text-uppercase mb-2">Panel · Nueva opción de pago</p>
                <h1 class="h2 fw-bold text-white mb-1">Agregar una opción de pago</h1>
                <p class="text-white-50 mb-0">Acá se carga solo el <strong class="text-white">título</strong>. La descripción se escribe en cada producto al elegir esta opción.</p>
            </div>
            <a href="index.php?content=admin_foma_de_pago" class="btn btn-outline-light rounded-pill px-4">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a opciones de pago
            </a>
        </div>
    </header>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- TODO: crear actions/add_foma_de_pago_acc.php que haga el INSERT (hoy ese archivo no existe) -->
            <form action="actions/add_foma_de_pago_acc.php" method="post" class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">

                <fieldset class="mb-4">
                    <legend class="formulario__leyenda"><span class="inventario__ficha-icono"><i class="bi bi-credit-card-2-front-fill" aria-hidden="true"></i></span> Opción de pago</legend>
                    <label
                        for="titulo"
                        class="form-label">
                        Título *
                    </label>
                    <input
                        type="text"
                        class="form-control"
                        id="titulo"
                        name="titulo"
                        maxlength="100"
                        placeholder="Ej: Transferencia bancaria"
                        required>
                    <p class="form-text mb-0">Hasta <strong>100 caracteres</strong>. No puede repetirse con otra opción de pago.</p>
                </fieldset>

                <!-- ===== BOTONES ===== -->
                <div class="d-flex flex-column flex-sm-row justify-content-end gap-2 border-top pt-4">
                    <a href="index.php?content=admin_foma_de_pago" class="btn btn-light rounded-pill px-4">Cancelar</a>
                    <button type="submit" class="btn inventario__btn-agregar rounded-pill px-4">
                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Guardar opción de pago
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
