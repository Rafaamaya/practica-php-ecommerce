<?php
// Login de clientes: se pide al momento de concretar la compra
// TODO: mostrar un aviso cuando llega ?status= en la URL (por ejemplo, usuario o contraseña incorrectos)
// TODO: definir qué action procesa este formulario (hoy apunta al mismo auth_login.php del panel)
// y a dónde vuelve el cliente después de ingresar (por ejemplo, a confirmar la compra)
?>

<section class="py-4 mb-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <!-- ===== FORMULARIO ===== -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <header class="login-compra__encabezado text-center text-white p-4">
                    <span class="login-compra__icono mb-3"><i class="bi bi-bag-check-fill" aria-hidden="true"></i></span>
                    <h1 class="h3 fw-bold mb-1">Iniciá sesión</h1>
                    <p class="text-white-50 mb-0">para concretar tu compra</p>
                </header>

                <form action="admin/actions/auth_login.php" method="post" class="p-4 p-lg-5">

                    <!-- El origen viaja oculto: el action lo necesita para saber a qué login pertenece el usuario (panel o tienda) -->
                    <input type="hidden" name="origen" value="tienda">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                name="email"
                                maxlength="255"
                                autocomplete="email"
                                required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key-fill" aria-hidden="true"></i></span>
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                autocomplete="current-password"
                                required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Ingresar y continuar
                    </button>

                    <p class="text-center small mt-4 mb-0">
                        <a href="index.php?content=products&etiqueta=todo" class="link-secondary">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Seguir viendo productos
                        </a>
                    </p>
                </form>

            </div>

            <!-- ===== POR QUÉ PEDIMOS INICIAR SESIÓN (debajo de la tarjeta) ===== -->
            <div class="mt-4 px-2">
                <h2 class="h5 fw-bold">¿Por qué te pedimos que ingreses?</h2>
                <p class="text-secondary">Así sabemos quién hace el pedido y podemos acompañarte hasta que la figura llegue a tus manos.</p>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex gap-3">
                        <i class="bi bi-receipt text-secondary fs-5" aria-hidden="true"></i>
                        <span>Tu compra queda <strong>asociada a tu cuenta</strong>.</span>
                    </li>
                    <li class="list-group-item d-flex gap-3">
                        <i class="bi bi-chat-dots text-secondary fs-5" aria-hidden="true"></i>
                        <span>Te podemos <strong>contactar</strong> por la impresión, la pintura y el envío.</span>
                    </li>
                    <li class="list-group-item d-flex gap-3">
                        <i class="bi bi-shield-check text-secondary fs-5" aria-hidden="true"></i>
                        <span>Tus datos se usan <em>solo</em> para gestionar el pedido.</span>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</section>