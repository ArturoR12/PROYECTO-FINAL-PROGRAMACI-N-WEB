<?php
$host = "sql302.infinityfree.com";
$db = "if0_41614406_dblibreria";
$user = "if0_41614406";
$pass = "xewXZbx26nf";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>