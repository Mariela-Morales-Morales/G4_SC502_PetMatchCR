
<?php
session_start();

require_once "../config/conexion.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: inicioSesion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: publicaciones.php");
    exit();
}

$id = filter_input(INPUT_POST, "id_mascota", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: publicaciones.php");
    exit();
}

$consulta = $conexion->prepare(
    "SELECT fotografia FROM mascotas
     WHERE id_mascota = ? AND id_usuario = ?"
);
$consulta->execute([$id, $_SESSION["id_usuario"]]);
$mascota = $consulta->fetch();

if (!$mascota) {
    http_response_code(403);
    exit("No tienes permiso para eliminar esta publicación.");
}

// Eliminar la publicación.
$eliminar = $conexion->prepare(
    "DELETE FROM mascotas WHERE id_mascota = ? AND id_usuario = ?"
);
$eliminar->execute([$id, $_SESSION["id_usuario"]]);

// Eliminar la fotografía si pertenece a nuestra carpeta de cargas.
if (strpos($mascota["fotografia"], "uploads/mascotas/") === 0) {
    $ruta = __DIR__ . "/../" . $mascota["fotografia"];

    if (is_file($ruta)) {
        unlink($ruta);
    }
}

header("Location: publicaciones.php?eliminado=1");
exit();
