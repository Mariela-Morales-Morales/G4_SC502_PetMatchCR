
<?php
session_start();
require_once "../config/conexion.php";

// Comprobar que el usuario haya iniciado sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: inicioSesion.php");
    exit();
}

$idUsuario = $_SESSION["id_usuario"];
$mensaje = "";

// Actualizar información personal
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");

    if ($nombre === "" || $telefono === "" || $correo === "") {

        $mensaje = "Todos los campos son obligatorios.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "El correo electrónico no es válido.";

    } else {

        // Comprobar que el correo no pertenezca a otro usuario
        $sql = "SELECT id_usuario
                FROM usuarios
                WHERE correo = ? AND id_usuario != ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$correo, $idUsuario]);

        if ($consulta->fetch()) {

            $mensaje = "Este correo ya pertenece a otro usuario.";

        } else {

            // Actualizar datos
            $sql = "UPDATE usuarios
                    SET nombre = ?, telefono = ?, correo = ?
                    WHERE id_usuario = ?";

            $actualizar = $conexion->prepare($sql);

            if ($actualizar->execute([
                $nombre,
                $telefono,
                $correo,
                $idUsuario
            ])) {

                // Actualizar datos de la sesión
                $_SESSION["nombre"] = $nombre;
                $_SESSION["correo"] = $correo;

                $mensaje = "¡Tu perfil se actualizó correctamente!";

            } else {

                $mensaje = "No fue posible actualizar tu perfil.";

            }
        }
    }
}

// Consultar información actualizada
$sql = "SELECT id_usuario, nombre, correo, telefono, rol
        FROM usuarios
        WHERE id_usuario = ?";

$consulta = $conexion->prepare($sql);
$consulta->execute([$idUsuario]);

$usuario = $consulta->fetch();

if (!$usuario) {
    session_destroy();
    header("Location: inicioSesion.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Mi perfil</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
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
            <li><a href="../adopciones/solicitar-adopcion.html">Adoptar</a></li>
            <li><a href="../index.html#adopcion">Sobre la adopción</a></li>
            <li><a href="perfil.php" class="activo">Mi perfil</a></li>
            <li><a href="../index.html#contacto">Contacto</a></li>
        </ul>

        <a href="cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>

</header>

<main>

    <section class="contenedor-usuario">

        <div class="encabezado-pagina">

            <span class="etiqueta-catalogo">
                Tu espacio personal
            </span>

            <h1>Mi perfil ♡</h1>

            <p>
                Consulta y modifica tu información personal
                en PetMatch CR.
            </p>

        </div>

        <div class="dos-columnas">

            <aside class="panel-usuario resumen-perfil">

                <div class="avatar-usuario">
                    <?= htmlspecialchars(
                        strtoupper(substr($usuario["nombre"], 0, 1))
                    ) ?>
                </div>

                <h2>
                    <?= htmlspecialchars($usuario["nombre"]) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($usuario["correo"]) ?>
                </p>

                <p>
                    Rol: <?= htmlspecialchars($usuario["rol"]) ?>
                </p>

                <ul class="lista-enlaces">

                    <li>
                        <a href="perfil.php">Editar mis datos</a>
                    </li>

                    <li>
                        <a href="../mascota/registroMascota.html">
                            Registrar una mascota
                        </a>
                    </li>

                    <li>
                        <a href="../mascota/publicaciones.html">
                            Mis publicaciones
                        </a>
                    </li>

                    <li>
                        <a href="../adopciones/mis-solicitudes.html">
                            Mis solicitudes de adopción
                        </a>
                    </li>

                    <?php if ($usuario["rol"] === "Administrador"): ?>

                        <li>
                            <a href="../administracion/usuarios.php">
                                Administrar usuarios
                            </a>
                        </li>

                    <?php endif; ?>

                    <li>
                        <a href="cerrarSesion.php">
                            Cerrar sesión
                        </a>
                    </li>

                </ul>

            </aside>

            <section class="panel-usuario">

                <h2>Información personal</h2>

                <form method="POST" action="" class="formulario">

                    <div class="campo completo">

                        <label for="nombre">Nombre completo</label>

                        <input
                            id="nombre"
                            name="nombre"
                            type="text"
                            value="<?= htmlspecialchars($usuario["nombre"]) ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label for="telefono">Teléfono</label>

                        <input
                            id="telefono"
                            name="telefono"
                            type="tel"
                            value="<?= htmlspecialchars($usuario["telefono"] ?? "") ?>"
                            required>

                    </div>

                    <div class="campo">

                        <label for="correo">Correo electrónico</label>

                        <input
                            id="correo"
                            name="correo"
                            type="email"
                            value="<?= htmlspecialchars($usuario["correo"]) ?>"
                            required>

                    </div>

                    <div class="acciones-formulario">

                        <button class="boton-verde" type="submit">
                            Guardar cambios
                        </button>

                    </div>

                </form>

                <?php if ($mensaje !== ""): ?>

                    <p class="mensaje" role="status">
                        <?= htmlspecialchars($mensaje) ?>
                    </p>

                <?php endif; ?>

            </section>

        </div>

    </section>

</main>

<footer class="pie-pagina" id="contacto">

    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>

</footer>

</body>
</html>