<?php
require_once "funciones-admin.php";
$totales = [];
foreach (["usuarios", "mascotas", "solicitudes_adopcion"] as $tabla) {
    $totales[$tabla] = (int)$conexion->query("SELECT COUNT(*) FROM " . $tabla)->fetchColumn();
}
$estados = [];
$registros = $conexion->query("SELECT estado_solicitud, COUNT(*) AS cantidad FROM solicitudes_adopcion GROUP BY estado_solicitud")->fetchAll(PDO::FETCH_ASSOC);
foreach ($registros as $registro) {
    $estados[$registro["estado_solicitud"]] = $registro["cantidad"];
}

?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Panel de administración</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">
    <link rel="stylesheet" href="../css/administracion.css">
</head>

<body data-admin="resumen">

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
<h1 class="adopciones-titulo">Panel de administración</h1>
<p class="adopciones-descripcion">Resumen de registros de MySQL.</p>
<nav class="adopciones-nav" aria-label="Administración"><a href="index.php" class="activo" aria-current="page">Resumen</a>
<a href="usuarios.php">Usuarios</a>
<a href="mascotas.php">Mascotas</a>
<a href="solicitudes.php">Solicitudes</a>
</nav>
<?php if (isset($_GET["actualizado"])): ?><p class="adopciones-mensaje">Operación procesada.</p><?php endif; ?>
<section class="admin-resumen">
<?php foreach (["usuarios" => ["Usuarios", "usuarios.php"], "mascotas" => ["Mascotas", "mascotas.php"], "solicitudes_adopcion" => ["Solicitudes", "solicitudes.php"]] as $tabla => $datos): ?>
<a class="adopciones-tarjeta" href="<?= escapar($datos[1]) ?>"><h2><?= escapar($datos[0]) ?></h2><p class="admin-total"><?= $totales[$tabla] ?></p></a>
<?php endforeach; ?></section>
<section class="adopciones-tarjeta"><h2>Solicitudes por estado</h2><div class="admin-estadisticas">
<?php foreach (array_unique(array_merge(["Pendiente", "En revisión", "Aprobada", "Rechazada"], array_keys($estados))) as $estado): ?>
<div><label><?= escapar($estado) ?> (<?= (int)($estados[$estado] ?? 0) ?>)</label><progress aria-label="<?= escapar($estado) ?>" max="<?= max(1, $totales["solicitudes_adopcion"]) ?>" value="<?= (int)($estados[$estado] ?? 0) ?>"></progress></div>
<?php endforeach; ?></div></section>
</main>

    <!-- Pie de página -->
    <footer class="pie-pagina" id="contacto">
        <p>PetMatch CR — Plataforma de adopción responsable</p>
        <p>Un hogar cambia una vida. ♡</p>
    </footer>


</body>
</html>
