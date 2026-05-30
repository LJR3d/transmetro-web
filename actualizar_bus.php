<?php

include("conexion.php");

$id = $_POST['id'];
$placa = $_POST['placa'];
$capacidad = $_POST['capacidad'];
$estado = $_POST['estado'];

$sql = "UPDATE buses
SET placa='$placa',
capacidad='$capacidad',
estado='$estado'
WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: buses.php");

?>