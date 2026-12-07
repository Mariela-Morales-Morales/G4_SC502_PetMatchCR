<?php

require_once "funciones-adopciones.php";

exigirRol("Rescatista", $conexion);

$idRescatista = $_SESSION["id_usuario"];

$sql = "SELECT
            s.id_solicitud,
            s.fecha_solicitud,
            s.estado_solicitud,
            u.nombre AS adoptante,
            m.nombre AS mascota,
            m.raza
        FROM solicitudes_adopcion s
        INNER JOIN usuarios u
            ON s.id_usuario = u.id_usuario
        INNER JOIN mascotas m
            ON s.id_mascota = m.id_mascota
        WHERE m.id_usuario = ?
        ORDER BY s.fecha_solicitud DESC, s.id_solicitud DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute([$idRescatista]);

$solicitudes = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Solicitudes recibidas</title>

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
            <li><a href="solicitudes-recibidas.php" class="activo">Solicitudes</a></li>
            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>
        </ul>

        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>
</header>

<main class="adopciones-contenedor">

    <h1 class="adopciones-titulo">
        Panel del rescatista ♡
    </h1>

    <p class="adopciones-descripcion">
        Consulta las solicitudes de personas interesadas
        en adoptar tus mascotas y realiza el seguimiento
        de cada proceso.
    </p>

    <div class="adopciones-nav">

        <a href="solicitudes-recibidas.php" class="activo">
            Panel rescatista
        </a>

    </div>

    <section class="adopciones-lista">

        <?php if (empty($solicitudes)): ?>

            <div class="adopciones-mensaje">
                No tienes solicitudes de adopción recibidas.
            </div>

        <?php else: ?>

            <?php foreach ($solicitudes as $solicitud): ?>

                <article class="adopciones-tarjeta">

                    <h2>
                        Solicitud #<?= escapar($solicitud["id_solicitud"]) ?>
                        — <?= escapar($solicitud["mascota"]) ?>
                    </h2>

                    <p>
                        <strong>Adoptante:</strong>
                        <?= escapar($solicitud["adoptante"]) ?>
                    </p>

                    <p>
                        <strong>Raza:</strong>
                        <?= escapar($solicitud["raza"]) ?>
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        <?= escapar($solicitud["fecha_solicitud"]) ?>
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        <?= escapar($solicitud["estado_solicitud"]) ?>
                    </p>

                    <div class="adopciones-acciones">

                        <a class="adopciones-boton"
                           href="detalle-solicitud.php?id=<?= escapar($solicitud["id_solicitud"]) ?>">

                            Revisar solicitud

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