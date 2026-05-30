<?php

include("conexion.php");

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$ubicacion = $_POST['ubicacion'];
$capacidad = $_POST['capacidad'];

$sql = "UPDATE estaciones
SET nombre='$nombre',
ubicacion='$ubicacion',
capacidad='$capacidad'
WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: estaciones.php");

?>