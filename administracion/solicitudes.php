<?php
require_once "funciones-admin.php";
$opciones = ["Pendiente", "En revisión", "Aprobada", "Rechazada"];
$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!validarToken()) { http_response_code(403); exit("Solicitud inválida."); }
    $id = filter_var($_POST["id"] ?? "", FILTER_VALIDATE_INT);
    $mensaje = cambiarEstadoSolicitud($conexion, $id, $_POST["valor"] ?? "");
    if ($mensaje === "") { header("Location: solicitudes.php?actualizado=1"); exit(); }
}
$registros = $conexion->query("SELECT s.id_solicitud, m.nombre AS mascota, u.nombre AS solicitante, s.fecha_solicitud, s.estado_solicitud, s.motivo FROM solicitudes_adopcion s JOIN mascotas m ON m.id_mascota = s.id_mascota JOIN usuarios u ON u.id_usuario = s.id_usuario ORDER BY s.fecha_solicitud DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Supervisión de solicitudes</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">
    <link rel="stylesheet" href="../css/administracion.css">
</head>

<body data-admin="solicitudes">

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
<h1 class="adopciones-titulo">Supervisión de solicitudes</h1>
<p class="adopciones-descripcion">Consulta las solicitudes y actualiza su estado.</p>
<nav class="adopciones-nav" aria-label="Administración"><a href="index.php">Resumen</a>
<a href="usuarios.php">Usuarios</a>
<a href="mascotas.php">Mascotas</a>
<a href="solicitudes.php" class="activo" aria-current="page">Solicitudes</a>
</nav>
<?php if ($mensaje !== ""): ?><p class="adopciones-mensaje"><?= escapar($mensaje) ?></p><?php endif; ?>
<?php if (isset($_GET["actualizado"])): ?><p class="adopciones-mensaje">Operación procesada.</p><?php endif; ?>
<section class="adopciones-tarjeta"><div class="admin-tabla" tabindex="0"><table><thead><tr><th>Mascota</th><th>Solicitante</th><th>Fecha</th><th>Estado</th><th>Motivo</th><th>Acciones</th></tr></thead><tbody><?php foreach ($registros as $registro): ?><tr><td><?= escapar($registro["mascota"]) ?></td><td><?= escapar($registro["solicitante"]) ?></td><td><?= escapar($registro["fecha_solicitud"]) ?></td><td><?= escapar($registro["estado_solicitud"]) ?></td><td><?= escapar($registro["motivo"]) ?></td><td><?php selectorAdmin($registro["id_solicitud"], $registro["estado_solicitud"], $opciones); ?></td></tr><?php endforeach; ?><?php if (!$registros): ?><tr><td colspan="6">No hay registros.</td></tr><?php endif; ?></tbody></table></div></section>
</main>

    <!-- Pie de página -->
    <footer class="pie-pagina" id="contacto">
        <p>PetMatch CR — Plataforma de adopción responsable</p>
        <p>Un hogar cambia una vida. ♡</p>
    </footer>


</body>
</html>
