
<?php
session_start();
require_once "../config/conexion.php";

// Si ya inició sesión, enviarlo a su perfil
if (isset($_SESSION["id_usuario"])) {
    header("Location: perfil.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";
    $confirmar = $_POST["confirmar"] ?? "";

    if (
        $nombre === "" ||
        $telefono === "" ||
        $correo === "" ||
        $contrasena === "" ||
        $confirmar === ""
    ) {

        $mensaje = "Todos los campos son obligatorios.";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "El correo electrónico no es válido.";

    } elseif (strlen($contrasena) < 6) {

        $mensaje = "La contraseña debe tener al menos 6 caracteres.";

    } elseif ($contrasena !== $confirmar) {

        $mensaje = "Las contraseñas no coinciden.";

    } else {

        // Comprobar si el correo ya existe
        $consulta = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE correo = ?"
        );

        $consulta->execute([$correo]);

        if ($consulta->fetch()) {

            $mensaje = "Este correo ya se encuentra registrado.";

        } else {

            // Cifrar la contraseña
            $claveSegura = password_hash(
                $contrasena,
                PASSWORD_DEFAULT
            );

            // Asignar el rol automáticamente
            $rol = "Adoptante";

            // Registrar usuario
            $sql = "INSERT INTO usuarios
                    (nombre, correo, contrasena, telefono, rol)
                    VALUES (?, ?, ?, ?, ?)";

            $insertar = $conexion->prepare($sql);

            if ($insertar->execute([
                $nombre,
                $correo,
                $claveSegura,
                $telefono,
                $rol
            ])) {

                $mensaje = "¡Cuenta creada correctamente! Ya puedes iniciar sesión.";

            } else {

                $mensaje = "No fue posible registrar el usuario.";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Registro de usuarios</title>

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
            <li><a href="../index.html#contacto">Contacto</a></li>
        </ul>

        <a href="inicioSesion.php" class="boton-ingresar">Ingresar</a>

    </nav>
</header>

<main>

    <section class="contenedor-usuario">

        <div class="encabezado-pagina">

            <span class="etiqueta-catalogo">
                Únete a nuestra comunidad
            </span>

            <h1>Crea tu cuenta ♡</h1>

            <p>
                Regístrate en PetMatch CR y comienza a encontrar
                nuevas oportunidades para ayudar a una mascota.
            </p>

        </div>

        <section class="tarjeta-formulario">

            <form method="POST" action="" class="formulario">

                <div class="campo">
                    <label for="nombre">Nombre completo</label>

                    <input
                        id="nombre"
                        name="nombre"
                        type="text"
                        placeholder="Ej. Ana Rodríguez"
                        value="<?= htmlspecialchars($_POST["nombre"] ?? "") ?>"
                        required>
                </div>

                <div class="campo">

                    <label for="telefono">Teléfono</label>

                    <input
                        id="telefono"
                        name="telefono"
                        type="tel"
                        placeholder="8888-8888"
                        value="<?= htmlspecialchars($_POST["telefono"] ?? "") ?>"
                        required>

                </div>

                <div class="campo completo">

                    <label for="correo">Correo electrónico</label>

                    <input
                        id="correo"
                        name="correo"
                        type="email"
                        placeholder="correo@ejemplo.com"
                        value="<?= htmlspecialchars($_POST["correo"] ?? "") ?>"
                        required>

                </div>

                <div class="campo">

                    <label for="contrasena">Contraseña</label>

                    <input
                        id="contrasena"
                        name="contrasena"
                        type="password"
                        minlength="6"
                        placeholder="Mínimo 6 caracteres"
                        required>

                </div>

                <div class="campo">

                    <label for="confirmar">Confirmar contraseña</label>

                    <input
                        id="confirmar"
                        name="confirmar"
                        type="password"
                        minlength="6"
                        placeholder="Repite tu contraseña"
                        required>

                </div>

                <div class="acciones-formulario">

                    <button class="boton-verde" type="submit">
                        Crear cuenta
                    </button>

                    <a href="inicioSesion.php" class="boton-borde">
                        Ya tengo una cuenta
                    </a>

                </div>

            </form>

            <?php if ($mensaje !== ""): ?>

                <p class="mensaje" role="status">
                    <?= htmlspecialchars($mensaje) ?>
                </p>

            <?php endif; ?>

        </section>

    </section>

</main>

<footer class="pie-pagina" id="contacto">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>