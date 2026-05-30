<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM buses WHERE id = $id";

$resultado = mysqli_query($conn, $sql);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Bus</title>

    <link rel="stylesheet" href="buses.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="main-content">

    <div class="form-container">

        <h2>Editar Bus</h2>

        <form action="actualizar_bus.php" method="POST" class="form-section">

            <input type="hidden"
            name="id"
            value="<?php echo $fila['id']; ?>">

            <input type="text"
            name="placa"
            value="<?php echo $fila['placa']; ?>"
            required>

            <input type="number"
            name="capacidad"
            value="<?php echo $fila['capacidad']; ?>"
            required>

            <select name="estado">

                <option <?php if($fila['estado']=="Activo") echo "selected"; ?>>
                    Activo
                </option>

                <option <?php if($fila['estado']=="Mantenimiento") echo "selected"; ?>>
                    Mantenimiento
                </option>

                <option <?php if($fila['estado']=="Fuera de servicio") echo "selected"; ?>>
                    Fuera de servicio
                </option>

            </select>

            <button type="submit" class="btn btn-warning">
                Actualizar Bus
            </button>

        </form>

    </div>

</div>

</body>
</html>