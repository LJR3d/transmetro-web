<?php

include("conexion.php");

$estacion = $_POST['estacion'];
$descripcion = $_POST['descripcion'];
$nivel = $_POST['nivel'];

$sql = "INSERT INTO alertas(estacion, descripcion, nivel, estado)
VALUES('$estacion','$descripcion','$nivel','Activa')";

mysqli_query($conn, $sql);

header("Location: alertas.php");

?>