<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Autores</title>
</head>
<body>

<h2>Lista de Autores</h2>

<?php
$sql = $conexion->query("SELECT * FROM autores");

foreach ($sql as $row) {
    echo "<p>" . $row['nombre'] . " " . $row['apellido'] . "</p>";
}
?>

<a href="index.php">Volver</a>

</body>
</html>