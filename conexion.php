<?php

$host = "sql201.infinityfree.com";
$usuario = "if0_42057647";
$password = "mrHD3Iu4HHj5";
$bd = "if0_42057647_transmetro_db";

$conn = mysqli_connect($host, $usuario, $password, $bd);

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}

?>