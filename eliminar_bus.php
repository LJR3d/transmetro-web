<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM buses WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: buses.php");

?>