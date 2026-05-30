<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "sql201.infinityfree.com";
$usuario = "if0_42057647";
$password = "mrHD3dIu4HHj5";
$bd = "if0_42057647_transmetro_db";

$conn = mysqli_connect($host, $usuario, $password, $bd);

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}

?>