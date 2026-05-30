<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM pilotos WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: pilotos.php");

?>