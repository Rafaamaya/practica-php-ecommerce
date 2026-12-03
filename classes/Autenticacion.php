<?php

class Autenticacion
{

    /**
     * Inicia sesión para un usuario dado.
     *
     * @param string $email El email del usuario que intenta iniciar sesión
     * @param string $password La contraseña proporcionada por el usuario
     * @return string|false|null Retorna el rol del usuario si la autenticación es exitosa, false si la contraseña es incorrecta, o null si el usuario no existe
     */
    public static function iniciarSesion(string $email, string $password)
    {
        $datosUsuario = Usuario::getPorEmail($email);

        if ($datosUsuario) {
            //SE ENCONTRÓ EL USUARIO, SE INICIA LA SESIÓN
            if (password_verify($password, $datosUsuario->getPassword())) {
                //LA CONTRASEÑA ES CORRECTA, SE INICIA LA SESIÓN
                $datosSesion['username'] = $datosUsuario->getNombreUsuario();
                $datosSesion['nombreCompleto'] = $datosUsuario->getNombreCompleto();
                $datosSesion['id'] = $datosUsuario->getId();
                $datosSesion['rol'] = $datosUsuario->getRol();
                $_SESSION['loggedIn'] = $datosSesion;
                return $datosUsuario->getRol();
            } else {
                //LA CONTRASEÑA ES INCORRECTA
                return false;
            }
        } else {
            //NO SE ENCONTRÓ EL USUARIO, SE PUEDE LANZAR UNA EXCEPCIÓN O MANEJAR EL ERROR DE OTRA MANERA
            return null;
        }
    }

    /**
     * Cierra la sesión del usuario actual.
     *
     * @return void
     */
    public static function cerrarSesion(): void
    {
        if (isset($_SESSION['loggedIn'])) {
            unset($_SESSION['loggedIn']);
        }
    }

    /**
     * Verifica si el usuario puede ver una vista según su nivel de restricción.
     *
     * Niveles (columna restringida de la tabla vistas):
     * - 0: vista pública, la ve cualquiera;
     * - 1: hace falta haber iniciado sesión, con cualquier rol;
     * - 2: solo para admin y superadmin (el panel).
     *
     * Si el usuario no tiene permiso, lo redirige con header(): sin sesión, al login
     * (la ruta es relativa, así que desde index.php va al login de la tienda y desde
     * admin/index.php al del panel); con sesión pero sin rol de admin, al login del panel.
     *
     * @param int $nivel Nivel de restricción de la vista (0, 1 o 2)
     * @return bool|null True si puede verla, false si se lo redirigió; null con nivel 1 y sesión iniciada (también puede verla)
     */
    public static function verify(int $nivel = 0)
    {
        if (!$nivel) {
            return true;
        }
        if (isset($_SESSION['loggedIn'])) {
            if ($nivel > 1) {
                if ($_SESSION['loggedIn']['rol'] === 'admin' || $_SESSION['loggedIn']['rol'] === 'superadmin') {
                    return true;
                } else {
                    header("Location: ../admin/index.php?content=login");
                    return false;
                }
            }
        } else {
            header("Location: index.php?content=login");
            return false;
        }
    }
}
