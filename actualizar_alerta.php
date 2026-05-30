<?php

include("conexion.php");

$id = $_POST['id'];
$estacion = $_POST['estacion'];
$descripcion = $_POST['descripcion'];
$nivel = $_POST['nivel'];
$estado = $_POST['estado'];

$sql = "UPDATE alertas
SET estacion='$estacion',
descripcion='$descripcion',
nivel='$nivel',
estado='$estado'
WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: alertas.php");

?>