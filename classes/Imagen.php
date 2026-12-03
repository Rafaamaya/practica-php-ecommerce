<?php

class Imagen
{
    private int $id;
    private int $producto_id;
    private string $ruta;
    private string $alt;
    private int $orden;

    /**
     * Devuelve todas las imágenes de un producto, ordenadas por el campo orden.
     *
     * @param int $productoId ID del producto
     * @return Imagen[] Array de objetos Imagen
     */
    public static function getImagenesPorProducto(int $productoId): array
    {
        $conexion = Conexion::getConexion();
        $query = "SELECT * FROM imagenes WHERE producto_id = :producto_id ORDER BY orden";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
            $PDOStatement->execute(['producto_id' => $productoId]);
            return $PDOStatement->fetchAll();
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al obtener las imágenes del producto. Intenta más tarde.");
        }
    }

    /**
     * Sube una imagen de un producto a la carpeta indicada, con un nombre nuevo.
     *
     * @param string $directorio Ruta de la carpeta donde se guarda la imagen
     * @param array $imagen La imagen tal como llega en $_FILES (name, tmp_name, etc.)
     * @param int $orden El orden de la imagen (1 = portada, 2 = segunda, 3 = tercera)
     * @return string El nombre con el que se guardó el archivo
     */
    public static function subirImagenes(string $directorio, array $imagen, int $orden): string
    {
        $nombreOriginal = $imagen['name'];
        $partesNombre = explode(".", $nombreOriginal);
        $extension = end($partesNombre);
        $nombreArchivo = "producto_" . time() . "_" . $orden . "." . $extension; // producto_1764696000_1.jpg, producto_1764696000_2.jpg, producto_1764696000_3.jpg

        $fileUpload = move_uploaded_file(
            $imagen['tmp_name'],
            $directorio . $nombreArchivo
        );

        if (!$fileUpload) {
            throw new Exception("Error al subir la imagen del producto.");
        } else {
            return $nombreArchivo;
        }
    }

    /**
     * Guarda en la tabla imagenes una imagen ya subida de un producto.
     *
     * @param int $productoId ID del producto al que pertenece la imagen
     * @param string $ruta Nombre del archivo (el que devuelve subirImagenes())
     * @param string $alt Texto alternativo de la imagen
     * @param int $orden Posición de la imagen (1 = portada, 2 y 3 = galería)
     * @return void
     */
    public static function insertImagen(int $productoId, string $ruta, string $alt, int $orden): void
    {
        $conexion = Conexion::getConexion();
        $query = "INSERT INTO imagenes (id, producto_id, ruta, alt, orden) VALUES (NULL, :producto_id, :ruta, :alt, :orden)";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute([
                'producto_id' => $productoId,
                'ruta' => $ruta,
                'alt' => $alt,
                'orden' => $orden
            ]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al guardar la imagen del producto. Intenta más tarde.");
        }
    }

    /**
     * Elimina la imagen del producto, borrando el archivo y la fila de la tabla.
     *
     * @return void
     */
    public function deleteImagen(): void
    {

        if ($this->orden === 1) {
            $archivo = __DIR__ . "/../img/productos/" . $this->ruta;
        } else {
            $archivo = __DIR__ . "/../img/detalle/" . $this->ruta;
        }
        if (file_exists($archivo)) {
            unlink($archivo);
        }

        $conexion = Conexion::getConexion();
        $query = "DELETE FROM imagenes WHERE id = :id";
        try {
            $PDOStatement = $conexion->prepare($query);
            $PDOStatement->execute(['id' => $this->id]);
        } catch (Throwable $th) {
            echo "<p>Se generó un error en el siguiente archivo: " . $th->getFile() . " en la línea " . $th->getLine() . "</p>";
            die("Error al eliminar la imagen. Intenta más tarde.");
        }
    }

    /**
     * Devuelve el id de la imagen.
     *
     * @return int El id de la imagen
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Devuelve el id del producto al que pertenece la imagen.
     *
     * @return int El id del producto al que pertenece la imagen
     */
    public function getProductoId(): int
    {
        return $this->producto_id;
    }

    /**
     * Devuelve el nombre del archivo de la imagen.
     *
     * @return string El nombre del archivo de la imagen
     */
    public function getRuta(): string
    {
        return $this->ruta;
    }

    /**
     * Devuelve el texto alternativo de la imagen.
     *
     * @return string El texto alternativo de la imagen
     */
    public function getAlt(): string
    {
        return $this->alt;
    }

    /**
     * Devuelve la posición de la imagen en la galería.
     *
     * @return int La posición de la imagen en la galería
     */
    public function getOrden(): int
    {
        return $this->orden;
    }

    /**
     * Asigna el id de la imagen.
     *
     * @param int $id El id de la imagen
     * @return void
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * Asigna el id del producto al que pertenece la imagen.
     *
     * @param int $producto_id El id del producto al que pertenece la imagen
     * @return void
     */
    public function setProductoId(int $producto_id): void
    {
        $this->producto_id = $producto_id;
    }

    /**
     * Asigna el nombre del archivo de la imagen.
     *
     * @param string $ruta El nombre del archivo de la imagen
     * @return void
     */
    public function setRuta(string $ruta): void
    {
        $this->ruta = $ruta;
    }

    /**
     * Asigna el texto alternativo de la imagen.
     *
     * @param string $alt El texto alternativo de la imagen
     * @return void
     */
    public function setAlt(string $alt): void
    {
        $this->alt = $alt;
    }

    /**
     * Asigna la posición de la imagen en la galería.
     *
     * @param int $orden La posición de la imagen en la galería
     * @return void
     */
    public function setOrden(int $orden): void
    {
        $this->orden = $orden;
    }
}
