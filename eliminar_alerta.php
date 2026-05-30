<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "DELETE FROM alertas WHERE id = $id";

mysqli_query($conn, $sql);

header("Location: alertas.php");

?>