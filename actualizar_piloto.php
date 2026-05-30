<?php

include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$educacion = $_POST['educacion'];

$sql = "UPDATE pilotos
SET nombre='$nombre',
telefono='$telefono',
direccion='$direccion',
educacion='$educacion'
WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: pilotos.php");

?>