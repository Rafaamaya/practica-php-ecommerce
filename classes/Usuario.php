<?php

class Usuario
{
    private int $id;
    private string $nombre_completo;
    private string $nombre_usuario;
    private string $email;
    private string $password;
    private string $rol;

    /**
     * Obtiene un usuario por su correo electrónico.
     *
     * @param string $email Correo electrónico del usuario.
     * @return ?Usuario Usuario encontrado o null si no se encuentra.
     */
    public static function getPorEmail(string $email): ?Usuario
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM usuarios WHERE email = :email";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
            $PDOStatement->execute(['email' => $email]);
            $usuario = $PDOStatement->fetch();
            return $usuario ? $usuario : null;
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al obtener el usuario. Intenta más tarde.");
        }
    }

    /**
     * Obtiene el identificador del usuario.
     *
     * @return int Identificador del usuario.
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Establece el identificador del usuario.
     *
     * @param int $id Identificador del usuario.
     * @return void
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * Obtiene el nombre completo del usuario.
     *
     * @return string Nombre completo del usuario.
     */
    public function getNombreCompleto(): string
    {
        return $this->nombre_completo;
    }

    /**
     * Establece el nombre completo del usuario.
     *
     * @param string $nombre_completo Nombre completo del usuario.
     * @return void
     */
    public function setNombreCompleto(string $nombre_completo): void
    {
        $this->nombre_completo = $nombre_completo;
    }

    /**
     * Obtiene el nombre de usuario.
     *
     * @return string Nombre de usuario.
     */
    public function getNombreUsuario(): string
    {
        return $this->nombre_usuario;
    }

    /**
     * Establece el nombre de usuario.
     *
     * @param string $nombre_usuario Nombre de usuario.
     * @return void
     */
    public function setNombreUsuario(string $nombre_usuario): void
    {
        $this->nombre_usuario = $nombre_usuario;
    }

    /**
     * Obtiene el correo electrónico del usuario.
     *
     * @return string Correo electrónico del usuario.
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Establece el correo electrónico del usuario.
     *
     * @param string $email Correo electrónico del usuario.
     * @return void
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * Obtiene la contraseña del usuario.
     *
     * @return string Contraseña del usuario.
     */
    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Establece la contraseña del usuario.
     *
     * @param string $password Contraseña del usuario.
     * @return void
     */
    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    /**
     * Obtiene el rol del usuario.
     *
     * @return string Rol del usuario.
     */
    public function getRol(): string
    {
        return $this->rol;
    }

    /**
     * Establece el rol del usuario.
     *
     * @param string $rol Rol del usuario.
     * @return void
     */
    public function setRol(string $rol): void
    {
        $this->rol = $rol;
    }
}
