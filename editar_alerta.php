<?php
include("conexion.php");

if(!isset($_GET['id'])){
    die("ID no proporcionado");
}

$id = $_GET['id'];

$resultado = mysqli_query($conn, "SELECT * FROM alertas WHERE id=$id");
$fila = mysqli_fetch_assoc($resultado);

if(isset($_POST['actualizar'])){

    $estacion = $_POST['estacion'];
    $descripcion = $_POST['descripcion'];
    $nivel = $_POST['nivel'];

    mysqli_query($conn, "
        UPDATE alertas 
        SET estacion='$estacion',
            descripcion='$descripcion',
            nivel='$nivel'
        WHERE id=$id
    ");

    header("Location: alertas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Alerta</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">

<h2>Editar Alerta #<?= $fila['id']; ?></h2>

<form method="POST" class="form-control p-3">

    <label>Estación</label>
    <input type="text" name="estacion" class="form-control"
           value="<?= $fila['estacion']; ?>" required>

    <label class="mt-2">Descripción</label>
    <input type="text" name="descripcion" class="form-control"
           value="<?= $fila['descripcion']; ?>" required>

    <label class="mt-2">Nivel</label>
    <select name="nivel" class="form-control">

        <option value="Baja"  <?= $fila['nivel']=="Baja"?"selected":"" ?>>Baja</option>
        <option value="Media" <?= $fila['nivel']=="Media"?"selected":"" ?>>Media</option>
        <option value="Alta"  <?= $fila['nivel']=="Alta"?"selected":"" ?>>Alta</option>

    </select>

    <button type="submit" name="actualizar"
            class="btn btn-success mt-3">
        Actualizar
    </button>

    <a href="alertas.php" class="btn btn-secondary mt-3">
        Volver
    </a>

</form>

</body>
</html>