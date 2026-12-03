<?php
session_start();

/**
 * Autoload de clases.
 *
 * Se usa para cargar automáticamente las clases cuando se instancian, sin necesidad de hacer require_once manualmente.
 * Se asume que cada clase está en un archivo con el mismo nombre que la clase, dentro de la carpeta classes.
 *
 * @param string $className Nombre de la clase a cargar
 * @return void
 */
function autoloadClasses(string $className): void
{
    $archivoDeClase = __DIR__ . "/../classes/$className.php";
    if (file_exists($archivoDeClase)) {
        require_once $archivoDeClase;
    } else {
        die("Error: No se pudo cargar la clase '$className'. Archivo no encontrado: $archivoDeClase");
    }
}

spl_autoload_register('autoloadClasses');
