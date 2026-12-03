<?php

require_once __DIR__ . "/../../functions/autoload.php";

$informacion = $_POST;
$imagenes = $_FILES;
$id = (int) ($informacion['id'] ?? 0);
$etiquetasElegidas = $informacion['etiquetas'] ?? [];
$pagosElegidos = $informacion['pagos'] ?? [];
$descripcionesPago = $informacion['descripcion_pago'] ?? [];

// Se trae el producto como está hoy: hacen falta sus imágenes para saber cuáles reemplazar
$producto = Producto::getPorId($id);

if (empty($_POST)) {
    header("Location: ../index.php?content=admin_prodcutos");
} elseif (!$producto) {
    header("Location: ../index.php?content=admin_prodcutos&status=notfound");
} else {
    try {
        // 1) Subir primero las imágenes nuevas (solo las de los campos donde se eligió un archivo).
        $imagenesNuevas = [];
        if ($imagenes['portada']['error'] === 0) {
            $imagenesNuevas[1] = Imagen::subirImagenes(__DIR__ . "/../../img/productos/", $imagenes['portada'], 1);
        }
        if ($imagenes['galeria_1']['error'] === 0) {
            $imagenesNuevas[2] = Imagen::subirImagenes(__DIR__ . "/../../img/detalle/", $imagenes['galeria_1'], 2);
        }
        if ($imagenes['galeria_2']['error'] === 0) {
            $imagenesNuevas[3] = Imagen::subirImagenes(__DIR__ . "/../../img/detalle/", $imagenes['galeria_2'], 3);
        }

        // 2) Datos propios del producto
        Producto::updateProducto(
            $id,
            $informacion['nombre'],
            $informacion['edicion'],
            $informacion['precio'],
            $informacion['descripcion'],
            $informacion['altura_cm'],
            $informacion['acabado'],
            (int) ($informacion['base_incluida'] ?? 0),
            $informacion['descripcion_extendida']
        );

        // 3) Etiquetas y formas de pago: se quitan todas y se vuelven a insertar las elegidas
        Etiqueta::deleteEtiquetasPorProducto($id);
        Etiqueta::insertEtiquetas($id, $etiquetasElegidas);
        FormaPago::deletePagosPorProducto($id);
        FormaPago::insertPagos($id, $pagosElegidos, $descripcionesPago);

        // 4) Imágenes reemplazadas: primero se borra la vieja y después se inserta la nueva
        foreach ($producto->getImagenList() as $imagen) {
            if (isset($imagenesNuevas[$imagen->getOrden()])) {
                $imagen->deleteImagen();
            }
        }
        foreach ($imagenesNuevas as $orden => $nombreArchivo) {
            if ($orden === 1) {
                $alt = "Figura de colección de " . $informacion['nombre'];
            } else {
                $alt = "Detalle de la figura de " . $informacion['nombre'];
            }
            Imagen::insertImagen($id, $nombreArchivo, $alt, $orden);
        }

        header("Location: ../index.php?content=admin_prodcutos&status=success");
    } catch (Throwable $th) {
        // subirImagenes() lanza una Exception si move_uploaded_file() no pudo guardar el archivo
        header("Location: ../index.php?content=edit_producto&id=" . $id . "&status=error_imagen");
    }
}
