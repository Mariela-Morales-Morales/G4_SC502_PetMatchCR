<?php
session_start();
require_once "../config/conexion.php";

if (isset($_SESSION["id_usuario"])) {
    header("Location: perfil.php");
    exit();
}

$mensaje = "";
$tipoMensaje = "";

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
        $tipoMensaje = "error";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo electrónico no es válido.";
        $tipoMensaje = "error";

    } elseif (strlen($contrasena) < 6) {
        $mensaje = "La contraseña debe tener al menos 6 caracteres.";
        $tipoMensaje = "error";

    } elseif ($contrasena !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipoMensaje = "error";

    } else {

        $consulta = $conexion->prepare(
            "SELECT id_usuario FROM usuarios WHERE correo = ?"
        );

        $consulta->execute([$correo]);

        if ($consulta->fetch()) {
            $mensaje = "Este correo ya se encuentra registrado.";
            $tipoMensaje = "error";

        } else {

            $claveSegura = password_hash($contrasena, PASSWORD_DEFAULT);
            $rol = "Adoptante";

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
                $tipoMensaje = "exito";
            } else {
                $mensaje = "No fue posible registrar el usuario.";
                $tipoMensaje = "error";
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

    <style>
        .mensaje-registro {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.5;
        }

        .mensaje-registro.exito {
            background-color: #e4f4e9;
            color: #24643b;
            border: 1px solid #a9d8b7;
        }

        .mensaje-registro.error {
            background-color: #fdeaea;
            color: #a52d2d;
            border: 1px solid #edb5b5;
        }

        .mensaje-registro a {
            display: inline-block;
            margin-top: 8px;
            color: inherit;
            font-weight: bold;
        }
    </style>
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
            <li><a href="../adopciones/solicitar-adopcion.php">Adoptar</a></li>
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

            <?php if ($mensaje !== ""): ?>

                <div class="mensaje-registro <?= $tipoMensaje ?>" role="status">
                    <?= htmlspecialchars($mensaje) ?>

                    <?php if ($tipoMensaje === "exito"): ?>
                        <br>
                        <a href="inicioSesion.php">Iniciar sesión</a>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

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

        </section>

    </section>

</main>

<footer class="pie-pagina" id="contacto">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>