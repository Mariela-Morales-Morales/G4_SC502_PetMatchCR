<?php

require_once "funciones-adopciones.php";

exigirRol("Adoptante", $conexion);

$idUsuario = $_SESSION["id_usuario"];

$sql = "SELECT
            s.id_solicitud,
            s.fecha_solicitud,
            s.estado_solicitud,
            s.telefono,
            s.vivienda,
            s.experiencia,
            s.motivo,
            m.nombre AS mascota,
            m.raza,
            m.fotografia,
            m.ubicacion
        FROM solicitudes_adopcion s
        INNER JOIN mascotas m
            ON s.id_mascota = m.id_mascota
        WHERE s.id_usuario = ?
        ORDER BY s.fecha_solicitud DESC, s.id_solicitud DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute([$idUsuario]);

$solicitudes = $consulta->fetchAll(PDO::FETCH_ASSOC);

function claseEstado($estado)
{
    switch ($estado) {
        case "Pendiente":
            return "estado-pendiente";

        case "En revisión":
            return "estado-revision";

        case "Aprobada":
            return "estado-aprobada";

        case "Rechazada":
            return "estado-rechazada";

        default:
            return "";
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Mis solicitudes</title>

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
            <li><a href="solicitar-adopcion.php">Adoptar</a></li>
            <li><a href="../index.html#adopcion">Sobre la adopción</a></li>
            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>
        </ul>

        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>
</header>

<main class="adopciones-contenedor">

    <h1 class="adopciones-titulo">Mis solicitudes ♡</h1>

    <p class="adopciones-descripcion">
        Consulta el estado de las solicitudes de adopción
        que has enviado.
    </p>

    <div class="adopciones-nav">

        <a href="solicitar-adopcion.php">
            Solicitar adopción
        </a>

        <a href="mis-solicitudes.php" class="activo">
            Mis solicitudes
        </a>

    </div>

    <section id="lista-solicitudes" class="adopciones-lista">

        <?php if (empty($solicitudes)): ?>

            <div class="adopciones-mensaje">
                Todavía no has enviado solicitudes de adopción.
            </div>

        <?php else: ?>

            <?php foreach ($solicitudes as $solicitud): ?>

                <article class="adopciones-tarjeta">

                    <h2>
                        Solicitud #<?= escapar($solicitud["id_solicitud"]) ?>
                        — <?= escapar($solicitud["mascota"]) ?>
                    </h2>

                    <p>
                        <strong>Raza:</strong>
                        <?= escapar($solicitud["raza"]) ?>
                    </p>

                    <p>
                        <strong>Ubicación:</strong>
                        <?= escapar($solicitud["ubicacion"]) ?>
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        <?= escapar($solicitud["fecha_solicitud"]) ?>
                    </p>

                    <p>
                        <strong>Vivienda:</strong>
                        <?= escapar($solicitud["vivienda"]) ?>
                    </p>

                    <span class="adopciones-estado <?= claseEstado($solicitud["estado_solicitud"]) ?>">

                        <?= escapar($solicitud["estado_solicitud"]) ?>

                    </span>

                    <div class="adopciones-acciones">

                        <a class="adopciones-boton secundario"
                           href="detalle-solicitud.php?id=<?= escapar($solicitud["id_solicitud"]) ?>">

                            Ver detalle

                        </a>

                    </div>

                </article>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</main>

<footer class="pie-pagina">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>