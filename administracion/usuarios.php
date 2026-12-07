<?php
require_once "funciones-admin.php";
$opciones = ["Adoptante", "Rescatista", "Administrador"];
actualizarAdmin($conexion, "UPDATE usuarios SET rol = ? WHERE id_usuario = ? AND id_usuario <> ?", [$_SESSION["id_usuario"]], $opciones, "usuarios.php");
$registros = $conexion->query("SELECT id_usuario, nombre, correo, telefono, rol FROM usuarios ORDER BY id_usuario DESC")->fetchAll();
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
                <a href="../adopciones/solicitar-adopcion.php">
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
<h1 class="adopciones-titulo">Administración de usuarios</h1>
<p class="adopciones-descripcion">Consulta usuarios y administra sus roles.</p>
<nav class="adopciones-nav" aria-label="Administración"><a href="index.php">Resumen</a>
<a href="usuarios.php" class="activo" aria-current="page">Usuarios</a>
<a href="mascotas.php">Mascotas</a>
<a href="solicitudes.php">Solicitudes</a>
</nav>
<?php if (isset($_GET["actualizado"])): ?><p class="adopciones-mensaje">Operación procesada.</p><?php endif; ?>
<section class="adopciones-tarjeta"><div class="admin-tabla" tabindex="0"><table><thead><tr><th>Nombre</th><th>Correo</th><th>Teléfono</th><th>Rol</th><th>Acciones</th></tr></thead><tbody><?php foreach ($registros as $registro): ?><tr><td><?= escapar($registro["nombre"]) ?></td><td><?= escapar($registro["correo"]) ?></td><td><?= escapar($registro["telefono"]) ?></td><td><?= escapar($registro["rol"]) ?></td><td><?php if ((int)$registro["id_usuario"] === (int)$_SESSION["id_usuario"]): ?>Cuenta actual<?php else: ?><?php selectorAdmin($registro["id_usuario"], $registro["rol"], $opciones); ?><?php endif; ?></td></tr><?php endforeach; ?><?php if (!$registros): ?><tr><td colspan="5">No hay registros.</td></tr><?php endif; ?></tbody></table></div></section>
</main>

<footer class="pie-pagina" id="contacto">

    <p>PetMatch CR — Plataforma de adopción responsable</p>

    <p>Un hogar cambia una vida. ♡</p>

</footer>

</body>
</html>