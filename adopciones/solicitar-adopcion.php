<?php

require_once "funciones-adopciones.php";

exigirRol("Adoptante", $conexion);

$mensaje = "";
$tipoMensaje = "";

$idUsuario = $_SESSION["id_usuario"];

$consultaUsuario = $conexion->prepare(
    "SELECT telefono FROM usuarios WHERE id_usuario = ?"
);

$consultaUsuario->execute([$idUsuario]);
$usuario = $consultaUsuario->fetch(PDO::FETCH_ASSOC);

$telefonoActual = $usuario["telefono"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!validarToken()) {

        $mensaje = "La sesión del formulario expiró. Intenta nuevamente.";

    } else {

        $idMascota = filter_var(
            $_POST["id_mascota"] ?? "",
            FILTER_VALIDATE_INT
        );

        $telefono = trim($_POST["telefono"] ?? "");
        $vivienda = trim($_POST["vivienda"] ?? "");
        $experiencia = trim($_POST["experiencia"] ?? "");
        $motivo = trim($_POST["motivo"] ?? "");

        if (
            !$idMascota ||
            $telefono === "" ||
            $vivienda === "" ||
            $experiencia === "" ||
            $motivo === ""
        ) {

            $mensaje = "Completa todos los campos.";

        } else {

            $consultaMascota = $conexion->prepare(
                "SELECT id_mascota, nombre
                 FROM mascotas
                 WHERE id_mascota = ?
                 AND estado = 'Disponible'"
            );

            $consultaMascota->execute([$idMascota]);
            $mascota = $consultaMascota->fetch(PDO::FETCH_ASSOC);

            if (!$mascota) {

                $mensaje = "La mascota seleccionada ya no está disponible.";

            } else {

                $duplicada = $conexion->prepare(
                    "SELECT id_solicitud
                     FROM solicitudes_adopcion
                     WHERE id_usuario = ?
                     AND id_mascota = ?
                     AND estado_solicitud <> 'Rechazada'
                     LIMIT 1"
                );

                $duplicada->execute([$idUsuario, $idMascota]);

                if ($duplicada->fetch()) {

                    $mensaje = "Ya tienes una solicitud activa para esta mascota.";

                } else {

                    $sql = "INSERT INTO solicitudes_adopcion
                            (
                                id_usuario,
                                id_mascota,
                                fecha_solicitud,
                                estado_solicitud,
                                telefono,
                                vivienda,
                                experiencia,
                                motivo
                            )
                            VALUES (?, ?, CURDATE(), 'Pendiente', ?, ?, ?, ?)";

                    $insertar = $conexion->prepare($sql);

                    $insertar->execute([
                        $idUsuario,
                        $idMascota,
                        $telefono,
                        $vivienda,
                        $experiencia,
                        $motivo
                    ]);

                    $mensaje = "¡Tu solicitud para adoptar a "
                             . $mascota["nombre"]
                             . " fue enviada correctamente!";

                    $tipoMensaje = "exito";

                    // Renovar token
                    unset($_SESSION["token_adopciones"]);
                }
            }
        }
    }
}

$consultaMascotas = $conexion->query(
    "SELECT id_mascota, nombre, raza, edad, ubicacion
     FROM mascotas
     WHERE estado = 'Disponible'
     ORDER BY nombre"
);

$mascotas = $consultaMascotas->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PetMatch CR | Solicitar adopción</title>

    <link rel="icon" href="../img/logos/05_Favicon_PetMatchCR.png">
    <link rel="stylesheet" href="../css/estilos.css">
    <link rel="stylesheet" href="../css/adopciones.css">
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
            <li><a href="solicitar-adopcion.php" class="activo">Adoptar</a></li>
            <li><a href="../index.html#adopcion">Sobre la adopción</a></li>
            <li><a href="../usuarios/perfil.php">Mi perfil</a></li>
        </ul>

        <a href="../usuarios/cerrarSesion.php" class="boton-ingresar">
            Cerrar sesión
        </a>

    </nav>
</header>

<main class="adopciones-contenedor">

    <h1 class="adopciones-titulo">Solicitar adopción ♡</h1>

    <p class="adopciones-descripcion">
        Completa el formulario para dar el primer paso
        hacia la adopción responsable de una mascota.
    </p>

    <div class="adopciones-nav">

        <a href="solicitar-adopcion.php" class="activo">
            Solicitar adopción
        </a>

        <a href="mis-solicitudes.php">
            Mis solicitudes
        </a>

    </div>

    <section class="adopciones-tarjeta">

        <h2>Formulario de solicitud</h2>

        <form method="POST" class="adopciones-formulario">

            <input type="hidden"
                   name="token"
                   value="<?= escapar(obtenerToken()) ?>">

            <div class="adopciones-campo completo">

                <label for="id_mascota">
                    Mascota que deseas adoptar
                </label>

                <select name="id_mascota" id="id_mascota" required>

                    <option value="">Selecciona una mascota</option>

                    <?php foreach ($mascotas as $mascota): ?>

                        <option value="<?= escapar($mascota["id_mascota"]) ?>"
                            <?= (string)($_POST["id_mascota"] ?? $_GET["id_mascota"] ?? "") ===
                                (string)$mascota["id_mascota"] ? "selected" : "" ?>>

                            <?= escapar($mascota["nombre"]) ?>
                            - <?= escapar($mascota["raza"]) ?>
                            (<?= escapar($mascota["ubicacion"]) ?>)

                        </option>

                    <?php endforeach; ?>

                </select>

                <?php if (empty($mascotas)): ?>
                    <p>No hay mascotas disponibles actualmente.</p>
                <?php endif; ?>

            </div>

            <div class="adopciones-campo">

                <label>Nombre completo</label>

                <input type="text"
                       value="<?= escapar($_SESSION["nombre"]) ?>"
                       readonly>

            </div>

            <div class="adopciones-campo">

                <label>Correo electrónico</label>

                <input type="email"
                       value="<?= escapar($_SESSION["correo"]) ?>"
                       readonly>

            </div>

            <div class="adopciones-campo">

                <label for="telefono">Teléfono</label>

                <input type="tel"
                       id="telefono"
                       name="telefono"
                       value="<?= escapar($_POST["telefono"] ?? $telefonoActual) ?>"
                       required>

            </div>

            <div class="adopciones-campo">

                <label for="vivienda">Tipo de vivienda</label>

                <select id="vivienda" name="vivienda" required>

                    <option value="">Selecciona una opción</option>

                    <?php
                    $viviendas = [
                        "Casa propia",
                        "Casa alquilada",
                        "Apartamento",
                        "Otro"
                    ];

                    foreach ($viviendas as $opcion):
                    ?>

                        <option value="<?= escapar($opcion) ?>"
                            <?= ($_POST["vivienda"] ?? "") === $opcion ? "selected" : "" ?>>
                            <?= escapar($opcion) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="adopciones-campo completo">

                <label for="experiencia">
                    ¿Tienes experiencia cuidando mascotas?
                </label>

                <textarea id="experiencia"
                          name="experiencia"
                          required><?= escapar($_POST["experiencia"] ?? "") ?></textarea>

            </div>

            <div class="adopciones-campo completo">

                <label for="motivo">
                    ¿Por qué deseas adoptar esta mascota?
                </label>

                <textarea id="motivo"
                          name="motivo"
                          required><?= escapar($_POST["motivo"] ?? "") ?></textarea>

            </div>

            <div class="adopciones-campo completo">

                <button type="submit"
                        class="adopciones-boton"
                        <?= empty($mascotas) ? "disabled" : "" ?>>

                    Enviar solicitud de adopción ♡

                </button>

            </div>

        </form>

        <?php if ($mensaje !== ""): ?>

            <div class="adopciones-mensaje">
                <?= escapar($mensaje) ?>
            </div>

        <?php endif; ?>

    </section>

</main>

<footer class="pie-pagina">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>