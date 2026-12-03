
<?php

session_start();
require_once "../config/conexion.php";

// Verificar que haya iniciado sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/inicioSesion.php");
    exit();
}

// Verificar que sea administrador
if ($_SESSION["rol"] !== "Administrador") {
    http_response_code(403);
    die("No tienes permisos para acceder a esta sección.");
}

// Consultar todos los usuarios
$sql = "SELECT id_usuario, nombre, correo, telefono, rol
        FROM usuarios
        ORDER BY id_usuario DESC";

$consulta = $conexion->query($sql);
$usuarios = $consulta->fetchAll();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Administración de usuarios</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">
    <link rel="stylesheet" href="../css/administracion.css">

</head>

<body data-admin="usuarios">

<header class="encabezado">

    <nav class="navegacion">

        <a href="../index.html" class="logo">
            <img src="../img/logos/04_Logo_Blanco_Para_Fondo_Verde.png"
                 alt="PetMatch CR">
        </a>

        <ul class="menu">

            <li><a href="../index.html">Inicio</a></li>

            <li><a href="../catalogo/index.php">Mascotas</a></li>

            <li>
                <a href="../adopciones/solicitar-adopcion.html">
                    Adoptar
                </a>
            </li>

            <li><a href="../index.html#adopcion">Sobre la adopción</a></li>

            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>

        </ul>

        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>

</header>

<main class="adopciones-contenedor">

    <h1 class="adopciones-titulo">
        Administración de usuarios
    </h1>

    <p class="adopciones-descripcion">
        Consulta los usuarios registrados en PetMatch CR.
    </p>

    <nav class="adopciones-nav" aria-label="Administración">

        <a href="index.html">Resumen</a>

        <a href="usuarios.php" class="activo" aria-current="page">
            Usuarios
        </a>

        <a href="mascotas.html">Mascotas</a>

        <a href="solicitudes.html">Solicitudes</a>

    </nav>

    <section class="adopciones-tarjeta">

        <h2>Usuarios registrados</h2>

        <p>
            Total de usuarios:
            <strong><?= count($usuarios) ?></strong>
        </p>

        <div class="admin-tabla" tabindex="0">

            <table>

                <thead>

                    <tr>
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                    </tr>

                </thead>

                <tbody>

                    <?php if (count($usuarios) > 0): ?>

                        <?php foreach ($usuarios as $usuario): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($usuario["nombre"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($usuario["correo"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($usuario["telefono"] ?? "") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($usuario["rol"]) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4">
                                No hay usuarios registrados.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

<footer class="pie-pagina" id="contacto">

    <p>PetMatch CR — Plataforma de adopción responsable</p>

    <p>Un hogar cambia una vida. ♡</p>

</footer>

</body>
</html>