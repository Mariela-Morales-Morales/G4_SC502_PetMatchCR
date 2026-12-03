
<?php
session_start();
require_once "../config/conexion.php";

// Evitar que una persona autenticada vuelva al login
if (isset($_SESSION["id_usuario"])) {
    header("Location: perfil.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo = trim($_POST["correo"] ?? "");
    $contrasena = $_POST["contrasena"] ?? "";

    if ($correo === "" || $contrasena === "") {

        $mensaje = "Completa todos los campos.";

    } else {

        // Buscar usuario por correo
        $sql = "SELECT * FROM usuarios WHERE correo = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([$correo]);

        $usuario = $consulta->fetch();

        // Verificar contraseña
        if (
            $usuario &&
            password_verify($contrasena, $usuario["contrasena"])
        ) {

            // Crear sesión segura
            session_regenerate_id(true);

            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["correo"] = $usuario["correo"];
            $_SESSION["rol"] = $usuario["rol"];

            // Redirigir al perfil
            header("Location: perfil.php");
            exit();

        } else {

            $mensaje = "Correo o contraseña incorrectos.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Iniciar sesión</title>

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

        <a href="registroUsuarios.php" class="boton-ingresar">
            Registrarse
        </a>

    </nav>

</header>

<main>

    <section class="contenedor-usuario">

        <div class="encabezado-pagina">

            <span class="etiqueta-catalogo">
                Qué alegría tenerte aquí
            </span>

            <h1>Iniciar sesión ♡</h1>

            <p>
                Ingresa a tu cuenta para administrar tu perfil
                y tus publicaciones.
            </p>

        </div>

        <section class="tarjeta-formulario">

            <form method="POST" action="" class="formulario">

                <div class="campo completo">

                    <label for="correo">Correo electrónico</label>

                    <input
                        id="correo"
                        name="correo"
                        type="email"
                        placeholder="correo@ejemplo.com"
                        required>

                </div>

                <div class="campo completo">

                    <label for="contrasena">Contraseña</label>

                    <input
                        id="contrasena"
                        name="contrasena"
                        type="password"
                        placeholder="Escribe tu contraseña"
                        required>

                </div>

                <div class="acciones-formulario">

                    <button class="boton-verde" type="submit">
                        Ingresar
                    </button>

                    <a href="registroUsuarios.php" class="boton-borde">
                        Crear una cuenta
                    </a>

                </div>

            </form>

            <?php if ($mensaje !== ""): ?>

                <p class="mensaje" role="alert">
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