<?php
session_start();

require_once "../config/conexion.php";
require_once "../config/mascotas.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/inicioSesion.php");
    exit();
}

require_once "../adopciones/funciones-adopciones.php";
exigirRol("Rescatista", $conexion);

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: publicaciones.php");
    exit();
}

if (!validarToken()) {
    http_response_code(403);
    exit("Solicitud inválida.");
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

$consulta = $conexion->prepare("SELECT id_solicitud FROM solicitudes_adopcion WHERE id_mascota = ?");
$consulta->execute([$id]);
if ($consulta->fetch()) {
    header("Location: publicaciones.php?error=solicitudes");
    exit();
}

try {
    $eliminar = $conexion->prepare("DELETE FROM mascotas WHERE id_mascota = ? AND id_usuario = ?");
    $eliminar->execute([$id, $_SESSION["id_usuario"]]);
} catch (PDOException $e) {
    header("Location: publicaciones.php?error=eliminar");
    exit();
}

eliminarFotografiaMascota($mascota["fotografia"]);

header("Location: publicaciones.php?eliminado=1");
exit();
