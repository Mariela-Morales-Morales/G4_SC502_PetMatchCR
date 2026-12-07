
<?php

require_once "funciones-admin.php";

// Estados permitidos para las mascotas.
$opciones = ["Disponible", "En proceso"];

$mensaje = "";

// Procesar cambios de estado.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Validar el token de seguridad.
    if (!validarToken()) {
        http_response_code(403);
        exit("Solicitud inválida.");
    }

    // Obtener y validar los datos recibidos.
    $idMascota = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    $nuevoEstado = $_POST["valor"] ?? "";

    if (
        !$idMascota ||
        $idMascota < 1 ||
        !in_array($nuevoEstado, $opciones, true)
    ) {
        http_response_code(400);
        exit("Datos inválidos.");
    }

    // Comprobar que la mascota exista.
    $consultaExiste = $conexion->prepare(
        "SELECT id_mascota
         FROM mascotas
         WHERE id_mascota = ?"
    );

    $consultaExiste->execute([$idMascota]);

    if (!$consultaExiste->fetch()) {
        http_response_code(404);
        exit("La mascota no existe.");
    }

    // Si se intenta cambiar a Disponible,
    // comprobar que no tenga una solicitud aprobada.
    if ($nuevoEstado === "Disponible") {

        $consultaAprobada = $conexion->prepare(
            "SELECT id_solicitud
             FROM solicitudes_adopcion
             WHERE id_mascota = ?
             AND estado_solicitud = 'Aprobada'
             LIMIT 1"
        );

        $consultaAprobada->execute([$idMascota]);

        if ($consultaAprobada->fetch()) {

            $mensaje = "No se puede cambiar a Disponible porque esta mascota tiene una solicitud de adopción aprobada.";

        }
    }

    // Si no hay restricciones, actualizar el estado.
    if ($mensaje === "") {

        actualizarAdmin(
            $conexion,
            "UPDATE mascotas SET estado = ? WHERE id_mascota = ?",
            [],
            $opciones,
            "mascotas.php"
        );

    }
}

// Consultar las mascotas registradas.
$sql = "SELECT
            m.id_mascota,
            m.nombre,
            e.nombre_especie,
            u.nombre AS responsable,
            m.estado
        FROM mascotas m
        INNER JOIN especies e
            ON e.id_especie = m.id_especie
        INNER JOIN usuarios u
            ON u.id_usuario = m.id_usuario
        ORDER BY m.id_mascota DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute();

$registros = $consulta->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Administración de mascotas</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">
    <link rel="stylesheet" href="../css/administracion.css">
</head>

<body data-admin="mascotas">

    <!-- Encabezado -->
    <header class="encabezado">

        <nav class="navegacion">

            <a href="../index.html" class="logo">
                <img
                    src="../img/logos/04_Logo_Blanco_Para_Fondo_Verde.png"
                    alt="PetMatch CR"
                >
            </a>

            <ul class="menu">

                <li>
                    <a href="../index.html">Inicio</a>
                </li>

                <li>
                    <a href="../catalogo/index.php">Mascotas</a>
                </li>

                <li>
                    <a href="../adopciones/solicitar-adopcion.php">
                        Adoptar
                    </a>
                </li>

                <li>
                    <a href="../index.html#adopcion">
                        Sobre la adopción
                    </a>
                </li>

                <li>
                    <a href="../index.html#contacto">
                        Contacto
                    </a>
                </li>

            </ul>

            <a
                href="../usuarios/cerrarSesion.php"
                class="boton-ingresar"
            >
                Cerrar sesión
            </a>

        </nav>

    </header>

    <!-- Contenido principal -->
    <main class="adopciones-contenedor">

        <h1 class="adopciones-titulo">
            Administración de mascotas
        </h1>

        <p class="adopciones-descripcion">
            Consulta las mascotas registradas en PetMatch CR
            y actualiza el estado de sus publicaciones.
        </p>

        <!-- Navegación de administración -->
        <nav class="adopciones-nav" aria-label="Administración">

            <a href="index.php">
                Resumen
            </a>

            <a href="usuarios.php">
                Usuarios
            </a>

            <a
                href="mascotas.php"
                class="activo"
                aria-current="page"
            >
                Mascotas
            </a>

            <a href="solicitudes.php">
                Solicitudes
            </a>

        </nav>

        <!-- Mensajes -->
        <?php if ($mensaje !== ""): ?>

            <p class="adopciones-mensaje" role="alert">
                <?= escapar($mensaje) ?>
            </p>

        <?php endif; ?>

        <?php if (isset($_GET["actualizado"])): ?>

            <p class="adopciones-mensaje" role="status">
                El estado de la mascota se actualizó correctamente.
            </p>

        <?php endif; ?>

        <!-- Tabla de mascotas -->
        <section class="adopciones-tarjeta">

            <h2>
                Mascotas registradas:
                <?= count($registros) ?>
            </h2>

            <div
                class="admin-tabla"
                tabindex="0"
                role="region"
                aria-label="Lista de mascotas registradas"
            >

                <table>

                    <thead>

                        <tr>
                            <th scope="col">Mascota</th>
                            <th scope="col">Especie</th>
                            <th scope="col">Responsable</th>
                            <th scope="col">Estado</th>
                            <th scope="col">Acciones</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($registros as $registro): ?>

                            <tr>

                                <td>
                                    <?= escapar($registro["nombre"]) ?>
                                </td>

                                <td>
                                    <?= escapar($registro["nombre_especie"]) ?>
                                </td>

                                <td>
                                    <?= escapar($registro["responsable"]) ?>
                                </td>

                                <td>
                                    <?= escapar($registro["estado"]) ?>
                                </td>

                                <td>

                                    <?php
                                    selectorAdmin(
                                        $registro["id_mascota"],
                                        $registro["estado"],
                                        $opciones
                                    );
                                    ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php if (empty($registros)): ?>

                            <tr>
                                <td colspan="5">
                                    No hay mascotas registradas.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- Pie de página -->
    <footer class="pie-pagina" id="contacto">

        <p>
            PetMatch CR — Plataforma de adopción responsable
        </p>

        <p>
            Un hogar cambia una vida. ♡
        </p>

    </footer>

</body>
</html>
