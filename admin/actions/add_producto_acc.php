<?php

require_once __DIR__ . "/../../functions/autoload.php";

$informacion = $_POST;
$imagenes = $_FILES;
$idProducto = null;
$etiquetasElegidas = $informacion['etiquetas'] ?? [];
$pagosElegidos = $informacion['pagos'] ?? [];
$descripcionesPago = $informacion['descripcion_pago'] ?? [];

if (empty($_POST)) {
    header("Location: ../index.php?content=admin_prodcutos");
} else {
    try {
        // 1) Subir los archivos primero: si alguno falla, no se crea el producto
        //    (un producto sin portada rompe el catálogo)
        $nombrePortada = Imagen::subirImagenes(__DIR__ . "/../../img/productos/", $imagenes['portada'], 1);

        // La galería es opcional: error 0 quiere decir que se eligió un archivo y llegó bien
        $nombreGaleria1 = null;
        if ($imagenes['galeria_1']['error'] === 0) {
            $nombreGaleria1 = Imagen::subirImagenes(__DIR__ . "/../../img/detalle/", $imagenes['galeria_1'], 2);
        }
        $nombreGaleria2 = null;
        if ($imagenes['galeria_2']['error'] === 0) {
            $nombreGaleria2 = Imagen::subirImagenes(__DIR__ . "/../../img/detalle/", $imagenes['galeria_2'], 3);
        }

        // 2) Guardar el producto y sus relaciones
        $idProducto = Producto::insertProducto(
            $informacion['nombre'],
            $informacion['edicion'],
            $informacion['precio'],
            $informacion['descripcion'],
            $informacion['altura_cm'],
            $informacion['acabado'],
            (int) ($informacion['base_incluida'] ?? 0),
            $informacion['descripcion_extendida']
        );
        Etiqueta::insertEtiquetas($idProducto, $etiquetasElegidas);
        FormaPago::insertPagos($idProducto, $pagosElegidos, $descripcionesPago);

        // 3) Guardar las imágenes en la tabla, con el id del producto recién creado
        Imagen::insertImagen($idProducto, $nombrePortada, "Figura de colección de " . $informacion['nombre'], 1);
        if ($nombreGaleria1 !== null) {
            Imagen::insertImagen($idProducto, $nombreGaleria1, "Detalle de la figura de " . $informacion['nombre'], 2);
        }
        if ($nombreGaleria2 !== null) {
            Imagen::insertImagen($idProducto, $nombreGaleria2, "Detalle de la figura de " . $informacion['nombre'], 3);
        }

        header("Location: ../index.php?content=admin_prodcutos&status=success");
    } catch (Throwable $th) {
        // subirImagenes() lanza una Exception si move_uploaded_file() no pudo guardar el archivo
        header("Location: ../index.php?content=add_producto&status=error_imagen");
    }
}
