<?php include("conexion.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libros</title>
</head>
<body>

<h2>Lista de Libros</h2>

<?php
$sql = $conexion->query("SELECT * FROM titulos");

foreach ($sql as $row) {
    echo "<div>";
    echo "<strong>" . $row['titulo'] . "</strong><br>";
    echo "Precio: $" . $row['precio'] . "<br><br>";
    echo "</div>";
}
?>

<a href="index.php">Volver</a>

</body>
</html>