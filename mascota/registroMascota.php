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

$mensaje = "";

$consultaEspecies = $conexion->query(
    "SELECT id_especie, nombre_especie FROM especies ORDER BY nombre_especie"
);
$especies = $consultaEspecies->fetchAll();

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
        $estado = trim($_POST["estado"] ?? "Disponible");
        $vacunas = trim($_POST["vacunas"] ?? "");
        $esterilizada = trim($_POST["esterilizada"] ?? "");
        $descripcion = trim($_POST["descripcion"] ?? "");

        if (
            $nombre === "" || $idEspecie <= 0 ||
            $raza === "" || $edad === "" ||
            $sexo === "" || $tamano === "" ||
            $ubicacion === "" || $descripcion === ""
        ) {
            throw new Exception("Completa todos los campos obligatorios.");
        }

        if (!in_array($estado, ["Disponible", "En proceso"], true)) {
            throw new Exception("El estado seleccionado no es válido.");
        }

        if (!in_array($sexo, ["Hembra", "Macho", "No se sabe"], true)) {
            throw new Exception("El sexo seleccionado no es válido.");
        }

        if (!in_array($tamano, ["Pequeño", "Mediano", "Grande"], true)) {
            throw new Exception("El tamaño seleccionado no es válido.");
        }

        if (!in_array($ubicacion, ["San José", "Alajuela", "Cartago", "Heredia", "Guanacaste", "Puntarenas", "Limón"], true) ||
            !in_array($vacunas, ["", "Al día", "Incompletas", "Sin vacunas"], true) ||
            !in_array($esterilizada, ["", "Sí", "No"], true)) {
            throw new Exception("Revisa los datos seleccionados.");
        }

        $foto = guardarFotografiaMascota($_FILES["fotografia"] ?? null);

        if (!$foto) {
            throw new Exception("Debes seleccionar una fotografía.");
        }

        $sql = "INSERT INTO mascotas
        (nombre, id_especie, raza, edad, tamano, descripcion,
         fotografia, ubicacion, estado, id_usuario, sexo, vacunas, esterilizada)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $insertar = $conexion->prepare($sql);

        $insertar->execute([
            $nombre,
            $idEspecie,
            $raza,
            $edad,
            $tamano,
            $descripcion,
            $foto,
            $ubicacion,
            $estado,
            $_SESSION["id_usuario"],
            $sexo,
            $vacunas,
            $esterilizada
        ]);

        header("Location: publicaciones.php?registro=exitoso");
        exit();

    } catch (Exception $e) {
        eliminarFotografiaMascota($foto);
        $mensaje = $e instanceof PDOException ? "No fue posible guardar la publicación." : $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetMatch CR | Registrar mascota</title>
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
        <span class="etiqueta-catalogo">Una nueva oportunidad</span>
        <h1>Registrar una mascota ♡</h1>
        <p>Completa la información para encontrarle un hogar.</p>
    </div>

    <section class="tarjeta-formulario form-mascota">

        <?php if ($mensaje !== ""): ?>
            <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
        <?php endif; ?>

        <form class="formulario" method="POST"
              enctype="multipart/form-data">
            <input type="hidden" name="token" value="<?= escapar(obtenerToken()) ?>">

            <div class="campo">
                <label>Nombre *</label>
                <input type="text" name="nombre" required>
            </div>

            <div class="campo">
                <label>Especie *</label>
                <select name="id_especie" required>
                    <option value="">Selecciona una especie</option>
                    <?php foreach ($especies as $especie): ?>
                        <option value="<?= $especie["id_especie"] ?>">
                            <?= htmlspecialchars($especie["nombre_especie"]) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo">
                <label>Raza *</label>
                <input type="text" name="raza" required>
            </div>

            <div class="campo">
                <label>Edad aproximada *</label>
                <input type="text" name="edad"
                       placeholder="Ej. 8 meses o 2 años" required>
            </div>

            <div class="campo">
                <label>Sexo *</label>
                <select name="sexo" required>
                    <option value="">Selecciona</option>
                    <option>Hembra</option>
                    <option>Macho</option>
                    <option>No se sabe</option>
                </select>
            </div>

            <div class="campo">
                <label>Tamaño *</label>
                <select name="tamano" required>
                    <option value="">Selecciona</option>
                    <option>Pequeño</option>
                    <option>Mediano</option>
                    <option>Grande</option>
                </select>
            </div>

            <div class="campo">
                <label>Provincia *</label>
                <select name="ubicacion" required>
                    <option value="">Selecciona</option>
                    <option>San José</option>
                    <option>Alajuela</option>
                    <option>Cartago</option>
                    <option>Heredia</option>
                    <option>Guanacaste</option>
                    <option>Puntarenas</option>
                    <option>Limón</option>
                </select>
            </div>

            <div class="campo">
                <label>Estado</label>
                <select name="estado">
                    <option>Disponible</option>
                    <option>En proceso</option>
                </select>
            </div>

            <div class="campo">
                <label>Vacunas</label>
                <select name="vacunas">
                    <option value="">No especificado</option>
                    <option>Al día</option>
                    <option>Incompletas</option>
                    <option>Sin vacunas</option>
                </select>
            </div>

            <div class="campo">
                <label>¿Está esterilizada?</label>
                <select name="esterilizada">
                    <option value="">No especificado</option>
                    <option>Sí</option>
                    <option>No</option>
                </select>
            </div>

            <div class="campo completo">
                <label>Descripción *</label>
                <textarea name="descripcion" required></textarea>
            </div>

            <div class="campo completo">
                <label>Fotografía *</label>
                <input type="file" name="fotografia"
                       accept=".jpg,.jpeg,.png,.webp" required>
                <small>Formatos permitidos: JPG, PNG y WEBP. Máximo 5 MB.</small>
            </div>

            <div class="acciones-formulario">
                <button type="submit" class="boton-verde">
                    Publicar mascota
                </button>
                <a href="publicaciones.php" class="boton-borde">
                    Cancelar
                </a>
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
