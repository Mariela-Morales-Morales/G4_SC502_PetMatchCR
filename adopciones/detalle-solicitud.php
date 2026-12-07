<?php

require_once "funciones-adopciones.php";

exigirSesion();
$idUsuario = $_SESSION["id_usuario"];
$consultaRol = $conexion->prepare("SELECT rol FROM usuarios WHERE id_usuario = ?");
$consultaRol->execute([$idUsuario]);
$rol = $consultaRol->fetchColumn();
if ($rol !== "Adoptante" && $rol !== "Rescatista") {
    http_response_code(403);
    exit("No tienes permisos para acceder a esta página.");
}
$esRescatista = $rol === "Rescatista";
$paginaSolicitudes = $esRescatista ? "solicitudes-recibidas.php" : "mis-solicitudes.php";
$idSolicitud = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
if (!$idSolicitud || $idSolicitud < 1) {
    exit("Solicitud no válida.");
}
$mensaje = "";

$sql = "SELECT
            s.id_solicitud,
            s.fecha_solicitud,
            s.estado_solicitud,
            s.telefono,
            s.vivienda,
            s.experiencia,
            s.motivo,
            u.nombre AS adoptante,
            u.correo,
            m.nombre AS mascota,
            m.raza,
            m.ubicacion
        FROM solicitudes_adopcion s
        INNER JOIN usuarios u
            ON s.id_usuario = u.id_usuario
        INNER JOIN mascotas m
            ON s.id_mascota = m.id_mascota
        WHERE s.id_solicitud = ?
        AND " . ($esRescatista ? "m.id_usuario" : "s.id_usuario") . " = ?";

$consulta = $conexion->prepare($sql);

$consulta->execute([
    $idSolicitud,
    $idUsuario
]);

$solicitud = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$solicitud) {
    http_response_code(404);
    exit("No se encontró la solicitud o no tienes permisos para verla.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!$esRescatista || !validarToken()) {
        http_response_code(403);
        exit("No tienes permisos para realizar esta operación.");
    }
    $mensaje = cambiarEstadoSolicitud($conexion, $idSolicitud, $_POST["estado"] ?? "");
    if ($mensaje === "") {
        $mensaje = "El estado de la solicitud fue actualizado.";
    }
    $consulta->execute([$idSolicitud, $idUsuario]);
    $solicitud = $consulta->fetch(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Detalle de solicitud</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">

</head>

<body>

<header class="encabezado">

    <nav class="navegacion">

        <a href="../index.html" class="logo">
            <img src="../img/logos/04_Logo_Blanco_Para_Fondo_Verde.png"
                 alt="PetMatch CR">
        </a>

        <ul class="menu">
            <li><a href="../index.html">Inicio</a></li>
            <li><a href="../catalogo/index.php">Mascotas</a></li>
            <li><a href="<?= escapar($paginaSolicitudes) ?>" class="activo">Solicitudes</a></li>
            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>
        </ul>

        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>

</header>

<main class="adopciones-contenedor">

    <h1 class="adopciones-titulo">
        Detalle de solicitud ♡
    </h1>

    <p class="adopciones-descripcion">
        Consulta la información y el seguimiento de la solicitud.
    </p>

    <div class="adopciones-nav">

        <a href="<?= escapar($paginaSolicitudes) ?>" class="activo">
            <?= $esRescatista ? "Panel rescatista" : "Mis solicitudes" ?>
        </a>

    </div>

    <?php if ($mensaje !== ""): ?>

        <div class="adopciones-mensaje" role="status">
            <?= escapar($mensaje) ?>
        </div>

    <?php endif; ?>

    <article class="adopciones-tarjeta adopciones-detalle">

        <h2>
            Solicitud #<?= escapar($solicitud["id_solicitud"]) ?>
            — <?= escapar($solicitud["mascota"]) ?>
        </h2>

        <p>
            <strong>Solicitante:</strong>
            <?= escapar($solicitud["adoptante"]) ?>
        </p>

        <p>
            <strong>Correo:</strong>
            <?= escapar($solicitud["correo"]) ?>
        </p>

        <p>
            <strong>Teléfono:</strong>
            <?= escapar($solicitud["telefono"]) ?>
        </p>

        <p>
            <strong>Vivienda:</strong>
            <?= escapar($solicitud["vivienda"]) ?>
        </p>

        <p>
            <strong>Experiencia:</strong>
            <?= escapar($solicitud["experiencia"]) ?>
        </p>

        <p>
            <strong>Motivo:</strong>
            <?= escapar($solicitud["motivo"]) ?>
        </p>

        <p>
            <strong>Fecha:</strong>
            <?= escapar($solicitud["fecha_solicitud"]) ?>
        </p>

        <p>
            <strong>Raza:</strong>
            <?= escapar($solicitud["raza"]) ?>
        </p>

        <p>
            <strong>Ubicación:</strong>
            <?= escapar($solicitud["ubicacion"]) ?>
        </p>

        <p>
            <strong>Estado actual:</strong>
            <?= escapar($solicitud["estado_solicitud"]) ?>
        </p>

        <?php if ($esRescatista): ?>
        <form method="POST" class="adopciones-formulario">

            <input type="hidden"
                   name="token"
                   value="<?= escapar(obtenerToken()) ?>">

            <div class="adopciones-campo completo">

                <label for="estado">
                    Actualizar estado de la solicitud
                </label>

                <select name="estado" id="estado" required>

                    <?php
                    $estados = [
                        "Pendiente",
                        "En revisión",
                        "Aprobada",
                        "Rechazada"
                    ];

                    foreach ($estados as $estado):
                    ?>

                        <option value="<?= escapar($estado) ?>"
                            <?= $solicitud["estado_solicitud"] === $estado
                                ? "selected" : "" ?>>

                            <?= escapar($estado) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="adopciones-campo completo">

                <button type="submit" class="adopciones-boton">
                    Guardar cambios
                </button>

            </div>

        </form>
        <?php endif; ?>

    </article>

    <a href="<?= escapar($paginaSolicitudes) ?>"
       class="adopciones-boton secundario">

        Volver a solicitudes

    </a>

</main>

<footer class="pie-pagina">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>