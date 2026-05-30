<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$telefono = $_POST['telefono'];
$direccion = $_POST['direccion'];
$educacion = $_POST['educacion'];

$sql = "INSERT INTO pilotos(nombre, telefono, direccion, educacion)
VALUES('$nombre','$telefono','$direccion','$educacion')";

mysqli_query($conn, $sql);

header("Location: pilotos.php");

?>