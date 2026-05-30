<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("conexion.php");

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$sql = "SELECT * FROM usuarios 
        WHERE usuario='$usuario' 
        AND password='$password'";

$resultado = mysqli_query($conn,$sql);

if(!$resultado){
    die("Error en consulta: " . mysqli_error($conn));
}

if(mysqli_num_rows($resultado) > 0){

    $_SESSION['usuario'] = $usuario;

    header("Location: dashboard.php");
    exit();

}else{

    echo "
    <script>
        alert('Usuario o contraseña incorrectos');
        window.location='login.php';
    </script>
    ";

}
?>