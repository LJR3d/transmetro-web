<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$ubicacion = $_POST['ubicacion'];
$capacidad = $_POST['capacidad'];

$sql = "INSERT INTO estaciones(nombre, ubicacion, capacidad)
VALUES('$nombre','$ubicacion','$capacidad')";

mysqli_query($conn, $sql);

header("Location: estaciones.php");

?>