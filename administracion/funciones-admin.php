<?php
require_once __DIR__ . "/../adopciones/funciones-adopciones.php";
exigirRol("Administrador", $conexion);
$consulta = $conexion->prepare("SELECT rol FROM usuarios WHERE id_usuario = ?");
$consulta->execute([$_SESSION["id_usuario"]]);
if ($consulta->fetchColumn() !== "Administrador") {
    http_response_code(403);
    exit("No tienes permisos para acceder a esta página.");
}
function actualizarAdmin($conexion, $sql, $valores, $permitidos, $pagina) {
    if ($_SERVER["REQUEST_METHOD"] !== "POST") return;
    if (!validarToken()) { http_response_code(403); exit("Solicitud inválida."); }
    $id = filter_var($_POST["id"] ?? null, FILTER_VALIDATE_INT);
    $valor = $_POST["valor"] ?? "";
    if (!$id || $id < 1 || !in_array($valor, $permitidos, true)) {
        http_response_code(400); exit("Datos inválidos.");
    }
    $consulta = $conexion->prepare($sql);
    $consulta->execute(array_merge([$valor, $id], $valores));
    header("Location: " . $pagina . "?actualizado=1");
    exit();
}
function selectorAdmin($id, $actual, $opciones) {
    echo '<form method="post" class="adopciones-acciones">';
    echo '<input type="hidden" name="token" value="' . escapar(obtenerToken()) . '">';
    echo '<input type="hidden" name="id" value="' . escapar($id) . '">';
    echo '<select name="valor" aria-label="Nuevo valor">';
    foreach ($opciones as $opcion) {
        echo '<option value="' . escapar($opcion) . '"' . ($actual === $opcion ? ' selected' : '') . '>' . escapar($opcion) . '</option>';
    }
    echo '</select><button class="adopciones-boton" type="submit">Guardar</button></form>';
}
