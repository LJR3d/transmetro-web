<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM estaciones WHERE id = $id";

$resultado = mysqli_query($conn, $sql);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Estación</title>

    <link rel="stylesheet" href="estaciones.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="main-content">

    <div class="form-container">

        <h2>Editar Estación</h2>

        <form action="actualizar_estacion.php"
        method="POST"
        class="form-section">

            <input type="hidden"
            name="id"
            value="<?php echo $fila['id']; ?>">

            <input type="text"
            name="nombre"
            value="<?php echo $fila['nombre']; ?>"
            required>

            <input type="text"
            name="ubicacion"
            value="<?php echo $fila['ubicacion']; ?>"
            required>

            <input type="number"
            name="capacidad"
            value="<?php echo $fila['capacidad']; ?>"
            required>

            <button type="submit"
            class="btn btn-warning">

                Actualizar Estación

            </button>

        </form>

    </div>

</div>

</body>
</html>