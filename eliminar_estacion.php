<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM estaciones WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: estaciones.php");

?>