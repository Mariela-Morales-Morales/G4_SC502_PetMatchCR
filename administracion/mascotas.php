<?php
require_once "funciones-admin.php";
$opciones = ["Disponible", "En proceso"];
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["valor"] ?? "") === "Disponible") {
    if (!validarToken()) { http_response_code(403); exit("Solicitud inválida."); }
    $consulta = $conexion->prepare("SELECT id_solicitud FROM solicitudes_adopcion WHERE id_mascota = ? AND estado_solicitud = 'Aprobada'");
    $consulta->execute([$_POST["id"] ?? ""]);
    if ($consulta->fetch()) { $mensaje = "La mascota tiene una solicitud aprobada."; }
}
if ($mensaje === "") actualizarAdmin($conexion, "UPDATE mascotas SET estado = ? WHERE id_mascota = ?", [], $opciones, "mascotas.php");
$registros = $conexion->query("SELECT m.id_mascota, m.nombre, e.nombre_especie, u.nombre AS responsable, m.estado FROM mascotas m JOIN especies e ON e.id_especie = m.id_especie JOIN usuarios u ON u.id_usuario = m.id_usuario ORDER BY m.id_mascota DESC")->fetchAll();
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
                <img src="../img/logos/04_Logo_Blanco_Para_Fondo_Verde.png"
                     alt="PetMatch CR">
            </a>

            <ul class="menu">
                <li>
                    <a href="../index.html">Inicio</a>
                </li>

                <li>
                    <a href="../catalogo/index.php">Mascotas</a>
                </li>

                <li>
                    <a href="../adopciones/solicitar-adopcion.php">Adoptar</a>
                </li>

                <li>
                    <a href="../index.html#adopcion">Sobre la adopción</a>
                </li>

                <li>
                    <a href="../index.html#contacto">Contacto</a>
                </li>
            </ul>

            <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">Cerrar sesión</a>

        </nav>
    </header>

    <main class="adopciones-contenedor">
<h1 class="adopciones-titulo">Administración de mascotas</h1>
<p class="adopciones-descripcion">Consulta y actualiza el estado de las publicaciones.</p>
<nav class="adopciones-nav" aria-label="Administración"><a href="index.php">Resumen</a>
<a href="usuarios.php">Usuarios</a>
<a href="mascotas.php" class="activo" aria-current="page">Mascotas</a>
<a href="solicitudes.php">Solicitudes</a>
</nav>
<?php if ($mensaje !== ""): ?><p class="adopciones-mensaje"><?= escapar($mensaje) ?></p><?php endif; ?>
<?php if (isset($_GET["actualizado"])): ?><p class="adopciones-mensaje">Operación procesada.</p><?php endif; ?>
<section class="adopciones-tarjeta"><div class="admin-tabla" tabindex="0"><table><thead><tr><th>Mascota</th><th>Especie</th><th>Responsable</th><th>Estado</th><th>Acciones</th></tr></thead><tbody><?php foreach ($registros as $registro): ?><tr><td><?= escapar($registro["nombre"]) ?></td><td><?= escapar($registro["nombre_especie"]) ?></td><td><?= escapar($registro["responsable"]) ?></td><td><?= escapar($registro["estado"]) ?></td><td><?php selectorAdmin($registro["id_mascota"], $registro["estado"], $opciones); ?></td></tr><?php endforeach; ?><?php if (!$registros): ?><tr><td colspan="5">No hay registros.</td></tr><?php endif; ?></tbody></table></div></section>
</main>

    <!-- Pie de página -->
    <footer class="pie-pagina" id="contacto">
        <p>PetMatch CR — Plataforma de adopción responsable</p>
        <p>Un hogar cambia una vida. ♡</p>
    </footer>


</body>
</html>
