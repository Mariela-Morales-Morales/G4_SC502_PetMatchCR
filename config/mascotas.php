
<?php

function guardarFotografiaMascota($archivo, $fotografiaAnterior = null)
{
    if (
        !isset($archivo) ||
        $archivo["error"] === UPLOAD_ERR_NO_FILE
    ) {
        return $fotografiaAnterior;
    }

    if ($archivo["error"] !== UPLOAD_ERR_OK) {
        throw new Exception("No se pudo cargar la fotografía.");
    }

    // Tamaño máximo: 5 MB.
    if ($archivo["size"] > 5 * 1024 * 1024) {
        throw new Exception("La fotografía no puede superar los 5 MB.");
    }

    // Validar el tipo real del archivo.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $tipo = $finfo->file($archivo["tmp_name"]);

    $tiposPermitidos = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];

    if (!isset($tiposPermitidos[$tipo])) {
        throw new Exception("Solo se permiten imágenes JPG, PNG o WEBP.");
    }

    $carpeta = __DIR__ . "/../uploads/mascotas/";

    if (!is_dir($carpeta)) {
        mkdir($carpeta, 0755, true);
    }

    $nombreArchivo = bin2hex(random_bytes(16))
                   . "." . $tiposPermitidos[$tipo];

    $destino = $carpeta . $nombreArchivo;

    if (!move_uploaded_file($archivo["tmp_name"], $destino)) {
        throw new Exception("No fue posible guardar la fotografía.");
    }

    // Eliminar la fotografía anterior si estaba en nuestra carpeta.
    if (
        $fotografiaAnterior &&
        strpos($fotografiaAnterior, "uploads/mascotas/") === 0
    ) {
        $rutaAnterior = __DIR__ . "/../" . $fotografiaAnterior;

        if (is_file($rutaAnterior)) {
            unlink($rutaAnterior);
        }
    }

    return "uploads/mascotas/" . $nombreArchivo;
}
