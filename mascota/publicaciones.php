<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/inicioSesion.php");
    exit();
}

require_once "../adopciones/funciones-adopciones.php";
exigirRol("Rescatista", $conexion);

$sql = "SELECT m.*, e.nombre_especie
        FROM mascotas m
        INNER JOIN especies e ON m.id_especie = e.id_especie
        WHERE m.id_usuario = ?
        ORDER BY m.id_mascota DESC";

$consulta = $conexion->prepare($sql);
$consulta->execute([$_SESSION["id_usuario"]]);
$mascotas = $consulta->fetchAll();

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetMatch CR | Mis publicaciones</title>
    <link rel="stylesheet" href="../css/usuariosMascotas.css">
    <link rel="stylesheet" href="../css/estilos.css">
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
            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>
        </ul>
        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">Cerrar sesión</a>
    </nav>
</header>

<main>
<section class="contenedor-usuario">

    <div class="encabezado-pagina">
        <span class="etiqueta-catalogo">Administra tus publicaciones</span>
        <h1>Mis publicaciones ♡</h1>
        <p>Revisa y actualiza las mascotas que has registrado.</p>
    </div>

    <div class="cabecera-publicaciones">
        <h2>Mascotas registradas</h2>
        <a href="registroMascota.php" class="boton-verde">
            + Registrar mascota
        </a>
    </div>

    <?php if (isset($_GET["registro"])): ?>
        <p class="mensaje">¡La mascota se registró correctamente!</p>
    <?php endif; ?>

    <?php if (isset($_GET["actualizado"])): ?>
        <p class="mensaje">¡La publicación se actualizó correctamente!</p>
    <?php endif; ?>

    <?php if (isset($_GET["eliminado"])): ?>
        <p class="mensaje">La publicación fue eliminada.</p>
    <?php endif; ?>

    <?php if (isset($_GET["error"]) && $_GET["error"] === "solicitudes"): ?>
        <p class="mensaje">No se puede eliminar una mascota con solicitudes de adopción. Se conserva su historial.</p>
    <?php elseif (isset($_GET["error"])): ?>
        <p class="mensaje">No fue posible eliminar la publicación.</p>
    <?php endif; ?>

    <?php if (count($mascotas) > 0): ?>

        <div class="cuadricula-publicaciones">

            <?php foreach ($mascotas as $mascota): ?>

                <article class="tarjeta-mascota">

                    <img
                        src="../<?= h($mascota["fotografia"]) ?>"
                        alt="<?= h($mascota["nombre"]) ?>"
                        style="width:100%;height:220px;object-fit:contain;"
                    >

                    <h3><?= h($mascota["nombre"]) ?></h3>

                    <p>
                        <?= h($mascota["nombre_especie"]) ?>
                        · <?= h($mascota["raza"]) ?>
                    </p>

                    <p>Estado: <?= h($mascota["estado"]) ?></p>

                    <div class="acciones-formulario">

                        <a class="boton-verde"
                           href="editarMascota.php?id=<?= (int)$mascota["id_mascota"] ?>">
                            Editar
                        </a>

                        <form method="POST" action="eliminarMascota.php"
                              onsubmit="return confirm('¿Seguro que deseas eliminar esta publicación?');">

                            <input type="hidden" name="token" value="<?= h(obtenerToken()) ?>">
                            <input type="hidden" name="id_mascota"
                                   value="<?= (int)$mascota["id_mascota"] ?>">

                            <button type="submit" class="boton-borde">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <p class="vacio">
            Todavía no tienes mascotas publicadas. ¡Registra la primera!
        </p>

    <?php endif; ?>

</section>
</main>

<footer class="pie-pagina">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>
