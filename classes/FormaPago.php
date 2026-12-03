<?php

class FormaPago
{
    private int $id;
    private string $titulo;
    private string $descripcion;

    /**
     * Devuelve todas las formas de pago ordenadas por id.
     *
     * Solo trae el id y el título: la descripción depende de cada producto
     * (está en producto_pagos), así que en estos objetos no se carga.
     *
     * @return FormaPago[] Array de objetos FormaPago
     */
    public static function getTodas(): array
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM formas_pago ORDER BY id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
            $PDOStatement->execute();
            return $PDOStatement->fetchAll();
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al obtener las formas de pago. Intenta más tarde.");
        }
    }

    /**
     * Busca una forma de pago por su id.
     *
     * Igual que getTodas(), solo trae el id y el título (la descripción depende de cada producto).
     *
     * @param int $id ID de la forma de pago
     * @return FormaPago|null Objeto FormaPago, o null si no existe
     */
    public static function getPorId(int $id): ?FormaPago
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM formas_pago WHERE id = :id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
            $PDOStatement->execute(['id' => $id]);
            $formaPago = $PDOStatement->fetch();
            return $formaPago ?: null;
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al obtener la forma de pago. Intenta más tarde.");
        }
    }

    /**
     * Devuelve las formas de pago de un producto, con la descripción propia de ese producto.
     *
     * Hace un INNER JOIN entre producto_pagos y formas_pago.
     *
     * @param int $productoId ID del producto
     * @return FormaPago[] Array de objetos FormaPago
     */
    public static function getPorProducto(int $productoId): array
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT formas_pago.id, formas_pago.titulo, producto_pagos.descripcion
                  FROM producto_pagos
                  INNER JOIN formas_pago ON formas_pago.id = producto_pagos.forma_pago_id
                  WHERE producto_pagos.producto_id = :producto_id
                  ORDER BY formas_pago.id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
            $PDOStatement->execute(['producto_id' => $productoId]);
            return $PDOStatement->fetchAll();
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al obtener las formas de pago. Intenta más tarde.");
        }
    }

    /**
     * Inserta una nueva forma de pago en la base de datos.
     *
     * Solo guarda el título: la descripción se carga en cada producto (tabla producto_pagos).
     *
     * @param string $titulo Título de la forma de pago (único, hasta 100 caracteres)
     * @return void
     */
    public static function insertFormaPago(string $titulo): void
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO formas_pago (id, titulo) VALUES (NULL, :titulo)";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['titulo' => $titulo]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al insertar la forma de pago. Intenta más tarde.");
        }
    }

    /**
     * Actualiza el título de una forma de pago existente.
     *
     * @param int $id ID de la forma de pago a actualizar
     * @param string $titulo Nuevo título de la forma de pago
     * @return void
     */
    public static function updateFormaPago(int $id, string $titulo): void
    {
        $conexion = Conexion::getConexion();
        $query = "UPDATE formas_pago SET titulo = :titulo WHERE id = :id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['titulo' => $titulo, 'id' => $id]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al actualizar la forma de pago. Intenta más tarde.");
        }
    }

    /**
     * Elimina esta forma de pago de la base de datos.
     *
     * Solo se borra si no está asignada a ningún producto
     * @return void
     */
    public function deleteFormaPago(): void
    {
        $conexion = Conexion::getConexion();
        $query = "DELETE FROM formas_pago WHERE id = :id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['id' => $this->id]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al eliminar la forma de pago. Intenta más tarde.");
        }
    }

    /**
     * Indica si una forma de pago está asignada a algún producto.
     *
     * Cuenta las filas de la tabla producto_pagos que tienen el id de esta forma de pago.
     *
     * @param int $id ID de la forma de pago
     * @return bool True si al menos un producto la tiene, false si no la usa ninguno
     */
    public static function tieneProductos(int $id): bool
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT COUNT(*) FROM producto_pagos WHERE forma_pago_id = :id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['id' => $id]);
            $count = $PDOStatement->fetchColumn();
            return $count > 0;
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al verificar si la forma de pago tiene productos. Intenta más tarde.");
        }
    }

    /**
     * Inserta las formas de pago asociadas a un producto.
     *
     * @param int $productoId ID del producto
     * @param array $pagos IDs de las formas de pago
     * @param array $descripciones Descripciones de las formas de pago
     * @return void
     */
    public static function insertPagos(int $productoId, array $pagos, array $descripciones): void
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO producto_pagos (id, producto_id, forma_pago_id, descripcion)
              VALUES (NULL, :producto_id, :forma_pago_id, :descripcion)";
        try {
            $PDOStatement = $conexion->prepare($query);
            foreach ($pagos as $formaPagoId) {
                $PDOStatement->execute([
                    'producto_id' => $productoId,
                    'forma_pago_id' => (int) $formaPagoId,
                    'descripcion' => trim($descripciones[$formaPagoId])
                ]);
            }
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al asignar las formas de pago al producto. Intenta más tarde.");
        }
    }

    /**
     * Elimina todas las formas de pago asociadas a un producto.
     *
     * Borra todas las filas de la tabla producto_pagos que tengan el id del producto.
     *
     * @param int $productoId ID del producto
     * @return void
     */
    public static function deletePagosPorProducto(int $productoId): void
    {
        $conexion = Conexion::getConexion();
        $query = "DELETE FROM producto_pagos WHERE producto_id = :producto_id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['producto_id' => $productoId]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al quitar las formas de pago del producto. Intenta más tarde.");
        }
    }

    /**
     * Devuelve el id de la forma de pago.
     *
     * @return int El id de la forma de pago
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Devuelve el título de la forma de pago.
     *
     * @return string El título de la forma de pago
     */
    public function getTitulo(): string
    {
        return $this->titulo;
    }

    /**
     * Devuelve la descripción de la forma de pago para este producto.
     *
     * @return string La descripción de la forma de pago para este producto
     */
    public function getDescripcion(): string
    {
        return $this->descripcion;
    }
}
