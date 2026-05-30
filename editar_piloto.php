<?php

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM pilotos WHERE id = $id";

$resultado = mysqli_query($conn, $sql);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Piloto</title>

    <link rel="stylesheet" href="pilotos.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2>Editar Piloto</h2>

    <form action="actualizar_piloto.php" method="POST">

        <input type="hidden"
        name="id"
        value="<?php echo $fila['id']; ?>">

        <div class="mb-3">
            <input type="text"
            name="nombre"
            class="form-control"
            value="<?php echo $fila['nombre']; ?>"
            required>
        </div>

        <div class="mb-3">
            <input type="text"
            name="telefono"
            class="form-control"
            value="<?php echo $fila['telefono']; ?>"
            required>
        </div>

        <div class="mb-3">
            <input type="text"
            name="direccion"
            class="form-control"
            value="<?php echo $fila['direccion']; ?>"
            required>
        </div>

        <div class="mb-3">

            <select name="educacion" class="form-select">

                <option <?php if($fila['educacion']=="Primaria") echo "selected"; ?>>
                    Primaria
                </option>

                <option <?php if($fila['educacion']=="Básicos") echo "selected"; ?>>
                    Básicos
                </option>

                <option <?php if($fila['educacion']=="Diversificado") echo "selected"; ?>>
                    Diversificado
                </option>

                <option <?php if($fila['educacion']=="Universidad") echo "selected"; ?>>
                    Universidad
                </option>

            </select>

        </div>

        <button type="submit" class="btn btn-warning">
            Actualizar Piloto
        </button>

    </form>

</div>

</body>
</html>