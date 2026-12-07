<?php
session_start();

require_once "../config/conexion.php";
require_once "../config/mascotas.php";

if (!isset($_SESSION["id_usuario"])) {
    header("Location: ../usuarios/inicioSesion.php");
    exit();
}

require_once "../adopciones/funciones-adopciones.php";
exigirRol("Rescatista", $conexion);

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: publicaciones.php");
    exit();
}

$consulta = $conexion->prepare(
    "SELECT * FROM mascotas WHERE id_mascota = ? AND id_usuario = ?"
);
$consulta->execute([$id, $_SESSION["id_usuario"]]);
$mascota = $consulta->fetch();

if (!$mascota) {
    http_response_code(404);
    exit("No se encontró la mascota o no tienes permiso para editarla.");
}

$especies = $conexion->query(
    "SELECT id_especie, nombre_especie FROM especies ORDER BY nombre_especie"
)->fetchAll();

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $foto = null;
    try {
        if (!validarToken()) {
            throw new Exception("La sesión del formulario expiró. Intenta nuevamente.");
        }
        $nombre = trim($_POST["nombre"] ?? "");
        $idEspecie = (int)($_POST["id_especie"] ?? 0);
        $raza = trim($_POST["raza"] ?? "");
        $edad = trim($_POST["edad"] ?? "");
        $sexo = trim($_POST["sexo"] ?? "");
        $tamano = trim($_POST["tamano"] ?? "");
        $ubicacion = trim($_POST["ubicacion"] ?? "");
        $estado = trim($_POST["estado"] ?? "");
        $vacunas = trim($_POST["vacunas"] ?? "");
        $esterilizada = trim($_POST["esterilizada"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");

        if (
            $nombre === "" || $idEspecie <= 0 ||
            $raza === "" || $edad === "" ||
            $sexo === "" || $tamano === "" ||
            $ubicacion === "" || $descripcion === ""
        ) {
            throw new Exception("Completa los campos obligatorios.");
        }

        if (!in_array($estado, ["Disponible", "En proceso"], true)) {
            throw new Exception("Estado no válido.");
        }

        if (!in_array($sexo, ["Hembra", "Macho", "No se sabe"], true)) {
            throw new Exception("Sexo no válido.");
        }

        if (!in_array($tamano, ["Pequeño", "Mediano", "Grande"], true)) {
            throw new Exception("Tamaño no válido.");
        }

        if ($estado === "Disponible") {
            $consulta = $conexion->prepare("SELECT id_solicitud FROM solicitudes_adopcion WHERE id_mascota = ? AND estado_solicitud = 'Aprobada'");
            $consulta->execute([$id]);
            if ($consulta->fetch()) {
                throw new Exception("No se puede cambiar a Disponible porque existe una solicitud aprobada.");
            }
        }

        if (!in_array($ubicacion, ["San José", "Alajuela", "Cartago", "Heredia", "Guanacaste", "Puntarenas", "Limón"], true) ||
            !in_array($vacunas, ["", "Al día", "Incompletas", "Sin vacunas"], true) ||
            !in_array($esterilizada, ["", "Sí", "No"], true)) {
            throw new Exception("Revisa los datos seleccionados.");
        }

        $foto = guardarFotografiaMascota(
            $_FILES["fotografia"] ?? null,
            $mascota["fotografia"]
        );

        $sql = "UPDATE mascotas SET
                nombre = ?, id_especie = ?, raza = ?, edad = ?,
                tamano = ?, descripcion = ?, fotografia = ?,
                ubicacion = ?, estado = ?, sexo = ?,
                vacunas = ?, esterilizada = ?
                WHERE id_mascota = ? AND id_usuario = ?";

        $actualizar = $conexion->prepare($sql);

        $actualizar->execute([
            $nombre, $idEspecie, $raza, $edad,
            $tamano, $descripcion, $foto,
            $ubicacion, $estado, $sexo,
            $vacunas, $esterilizada,
            $id, $_SESSION["id_usuario"]
        ]);

        if ($foto !== $mascota["fotografia"]) {
            eliminarFotografiaMascota($mascota["fotografia"]);
        }
        header("Location: publicaciones.php?actualizado=1");
        exit();

    } catch (Exception $e) {
        if ($foto !== $mascota["fotografia"]) {
            eliminarFotografiaMascota($foto);
        }
        $mensaje = $e instanceof PDOException ? "No fue posible guardar la publicación." : $e->getMessage();
    }
}

function h($valor) {
    return htmlspecialchars((string)$valor, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetMatch CR | Editar mascota</title>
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
        <span class="etiqueta-catalogo">Actualiza la información</span>
        <h1>Editar mascota ♡</h1>
    </div>

    <section class="tarjeta-formulario form-mascota">

        <?php if ($mensaje): ?>
            <p class="mensaje"><?= h($mensaje) ?></p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data" class="formulario">
            <input type="hidden" name="token" value="<?= escapar(obtenerToken()) ?>">

            <div class="campo">
                <label>Nombre *</label>
                <input name="nombre" required value="<?= h($mascota["nombre"]) ?>">
            </div>

            <div class="campo">
                <label>Especie *</label>
                <select name="id_especie" required>
                    <?php foreach ($especies as $especie): ?>
                        <option value="<?= $especie["id_especie"] ?>"
                            <?= $mascota["id_especie"] == $especie["id_especie"] ? "selected" : "" ?>>
                            <?= h($especie["nombre_especie"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Raza *</label>
                <input name="raza" required value="<?= h($mascota["raza"]) ?>">
            </div>

            <div class="campo">
                <label>Edad *</label>
                <input name="edad" required value="<?= h($mascota["edad"]) ?>">
            </div>

            <div class="campo">
                <label>Sexo *</label>
                <select name="sexo" required>
                    <?php foreach (["Hembra", "Macho", "No se sabe"] as $opcion): ?>
                        <option <?= $mascota["sexo"] === $opcion ? "selected" : "" ?>>
                            <?= h($opcion) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Tamaño *</label>
                <select name="tamano" required>
                    <?php foreach (["Pequeño", "Mediano", "Grande"] as $opcion): ?>
                        <option <?= $mascota["tamano"] === $opcion ? "selected" : "" ?>>
                            <?= h($opcion) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Provincia *</label>
                <select name="ubicacion" required>
                    <?php foreach (["San José", "Alajuela", "Cartago", "Heredia", "Guanacaste", "Puntarenas", "Limón"] as $opcion): ?>
                        <option <?= $mascota["ubicacion"] === $opcion ? "selected" : "" ?>>
                            <?= h($opcion) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Estado</label>
                <select name="estado">
                    <option <?= $mascota["estado"] === "Disponible" ? "selected" : "" ?>>Disponible</option>
                    <option <?= $mascota["estado"] === "En proceso" ? "selected" : "" ?>>En proceso</option>
                </select>
            </div>

            <div class="campo">
                <label>Vacunas</label>
                <select name="vacunas">
                    <?php foreach (["Al día", "Incompletas", "Sin vacunas"] as $opcion): ?>
                        <option <?= $mascota["vacunas"] === $opcion ? "selected" : "" ?>>
                            <?= h($opcion) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>¿Está esterilizada?</label>
                <select name="esterilizada">
                    <?php foreach (["Sí", "No"] as $opcion): ?>
                        <option <?= $mascota["esterilizada"] === $opcion ? "selected" : "" ?>>
                            <?= h($opcion) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo completo">
                <label>Descripción *</label>
                <textarea name="descripcion" required><?= h($mascota["descripcion"]) ?></textarea>
            </div>

            <div class="campo completo">
                <label>Fotografía actual</label>
                <img src="../<?= h($mascota["fotografia"]) ?>"
                     alt="Fotografía actual"
                     style="width:180px;max-height:180px;object-fit:contain;">

                <label>Nueva fotografía (opcional)</label>
                <input type="file" name="fotografia"
                       accept=".jpg,.jpeg,.png,.webp">
                <small>Si no seleccionas otra imagen, se conserva la actual.</small>
            </div>

            <div class="acciones-formulario">
                <button type="submit" class="boton-verde">Guardar cambios</button>
                <a href="publicaciones.php" class="boton-borde">Cancelar</a>
            </div>

        </form>
    </section>
</section>
</main>

<footer class="pie-pagina">
    <p>PetMatch CR — Plataforma de adopción responsable</p>
    <p>Un hogar cambia una vida. ♡</p>
</footer>

</body>
</html>
