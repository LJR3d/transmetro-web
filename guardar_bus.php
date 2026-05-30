<?php

include("conexion.php");

$placa = $_POST['placa'];
$capacidad = $_POST['capacidad'];
$estado = $_POST['estado'];

$sql = "INSERT INTO buses(placa, capacidad, estado)
VALUES('$placa','$capacidad','$estado')";

mysqli_query($conn, $sql);

header("Location: buses.php");

?>