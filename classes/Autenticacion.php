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
}
