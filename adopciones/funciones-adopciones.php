<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../config/conexion.php";

function exigirSesion()
{
    if (!isset($_SESSION["id_usuario"])) {
        header("Location: ../usuarios/inicioSesion.php");
        exit();
    }
}

function exigirRol($rol, $conexion)
{
    exigirSesion();

    $consulta = $conexion->prepare("SELECT rol FROM usuarios WHERE id_usuario = ?");
    $consulta->execute([$_SESSION["id_usuario"]]);
    if ($consulta->fetchColumn() !== $rol) {
        http_response_code(403);
        exit("No tienes permisos para acceder a esta página.");
    }
}

function escapar($valor)
{
    return htmlspecialchars(
        (string)($valor ?? ""),
        ENT_QUOTES,
        "UTF-8"
    );
}

function obtenerToken()
{
    if (empty($_SESSION["token_adopciones"])) {
        $_SESSION["token_adopciones"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token_adopciones"];
}

function validarToken()
{
    return isset($_POST["token"]) &&
        isset($_SESSION["token_adopciones"]) &&
        hash_equals(
            $_SESSION["token_adopciones"],
            $_POST["token"]
        );
}

function cambiarEstadoSolicitud($conexion, $id, $estado)
{
    $permitidos = ["Pendiente", "En revisión", "Aprobada", "Rechazada"];
    if (!in_array($estado, $permitidos, true)) {
        return "Estado no válido.";
    }
    $consulta = $conexion->prepare("SELECT id_mascota, estado_solicitud FROM solicitudes_adopcion WHERE id_solicitud = ?");
    $consulta->execute([$id]);
    $solicitud = $consulta->fetch(PDO::FETCH_ASSOC);
    if (!$solicitud) {
        return "Solicitud no encontrada.";
    }
    $idMascota = $solicitud["id_mascota"];
    if ($estado === "Aprobada") {
        $consulta = $conexion->prepare("SELECT id_solicitud FROM solicitudes_adopcion WHERE id_mascota = ? AND estado_solicitud = 'Aprobada' AND id_solicitud <> ?");
        $consulta->execute([$idMascota, $id]);
        if ($consulta->fetch()) {
            return "Esta mascota ya tiene otra solicitud aprobada.";
        }
        $actualizar = $conexion->prepare("UPDATE solicitudes_adopcion s INNER JOIN mascotas m ON s.id_mascota = m.id_mascota SET s.estado_solicitud = ?, m.estado = 'En proceso' WHERE s.id_solicitud = ?");
    } elseif ($solicitud["estado_solicitud"] === "Aprobada") {
        $actualizar = $conexion->prepare("UPDATE solicitudes_adopcion s INNER JOIN mascotas m ON s.id_mascota = m.id_mascota SET s.estado_solicitud = ?, m.estado = 'Disponible' WHERE s.id_solicitud = ?");
    } else {
        $actualizar = $conexion->prepare("UPDATE solicitudes_adopcion SET estado_solicitud = ? WHERE id_solicitud = ?");
    }
    $actualizar->execute([$estado, $id]);
    return "";
}
