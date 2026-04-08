<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$asunto = $_POST['asunto'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO contacto (fecha, correo, nombre, asunto, comentario)
VALUES (NOW(), :correo, :nombre, :asunto, :comentario)";

$stmt = $conexion->prepare($sql);

$stmt->bindParam(':correo', $correo);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':asunto', $asunto);
$stmt->bindParam(':comentario', $comentario);

$stmt->execute();

echo "<h2>Mensaje enviado correctamente ✔️</h2>";
echo "<a href='index.php'>Volver</a>";
?>