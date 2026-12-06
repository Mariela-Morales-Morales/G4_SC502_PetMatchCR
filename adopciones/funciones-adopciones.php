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

function exigirRol($rol)
{
    exigirSesion();

    if ($_SESSION["rol"] !== $rol) {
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