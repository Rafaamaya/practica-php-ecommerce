<?php
// TODO: mostrar un aviso cuando llega ?status= en la URL (por ejemplo, usuario o contraseña incorrectos),
// según lo que mande actions/auth_login.php
?>

<section class="py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">

                <!-- ===== ENCABEZADO (mismo estilo oscuro y dorado que el resto del panel) ===== -->
                <header class="inventario__hero text-center p-4 p-lg-5">
                    <span class="login__candado mb-3"><i class="bi bi-shield-lock-fill" aria-hidden="true"></i></span>
                    <p class="inventario__eyebrow text-uppercase mb-2">Panel de administración</p>
                    <h1 class="h3 fw-bold text-white mb-1">Iniciar sesión</h1>
                    <p class="text-white-50 mb-0">Ingresá con tu usuario para administrar la tienda.</p>
                </header>

                <!-- ===== FORMULARIO ===== -->
                <form action="actions/auth_login.php" method="post" class="p-4 p-lg-5">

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

                    <button type="submit" class="btn inventario__btn-agregar rounded-pill w-100 py-2">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Ingresar
                    </button>

                    <p class="text-center small text-secondary mt-4 mb-0">
                        <a href="../index.php" class="link-secondary">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> Volver a la tienda
                        </a>
                    </p>
                </form>

            </div>

        </div>
    </div>
</section>