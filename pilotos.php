<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
include("conexion.php");

$resultado = mysqli_query($conn, "SELECT * FROM pilotos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pilotos</title>

    <link rel="stylesheet" href="pilotos.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<div class="sidebar">

    <div class="logo">
        <img src="logo.png" alt="Logo">
        <h2>Transmetro</h2>
    </div>

    <ul>

        <li>
            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i>
                Inicio
            </a>
        </li>

        <li>
            <a href="buses.php">
                <i class="bi bi-bus-front"></i>
                Buses
            </a>
        </li>

        <li>
            <a href="estaciones.php">
                <i class="bi bi-building"></i>
                Estaciones
            </a>
        </li>

        <li>
            <a href="pilotos.php">
                <i class="bi bi-person"></i>
                Pilotos
            </a>
        </li>

        <li>
            <a href="alertas.php">
                <i class="bi bi-exclamation-triangle"></i>
                Alertas
            </a>
        </li>

        <li>
            <a href="reportes.php">
                <i class="bi bi-file-earmark-bar-graph"></i>
                Reportes
            </a>
        </li>

    </ul>

</div>

<div class="main-content">

    <div class="topbar">

        <div>
            <h1>Gestión de Pilotos</h1>
            <p>Administración y registro de pilotos Transmetro</p>
        </div>

        <div class="user-box">
            <i class="bi bi-person-circle"></i>
            <span>Administrador</span>
        </div>

    </div>

    <div class="form-container">

        <h2>Registrar Nuevo Piloto</h2>

        <form class="form-section"
        action="guardar_piloto.php"
        method="POST">

            <input type="text"
            name="nombre"
            placeholder="Nombre"
            required>

            <input type="text"
            name="telefono"
            placeholder="Teléfono"
            required>

            <input type="text"
            name="direccion"
            placeholder="Dirección"
            required>

            <select name="educacion">

                <option>Primaria</option>
                <option>Básicos</option>
                <option>Diversificado</option>
                <option>Universidad</option>

            </select>

            <button type="submit">
                Agregar Piloto
            </button>

        </form>

    </div>

    <div class="table-section">

        <h2>Listado de Pilotos</h2>

        <table class="table table-dark table-striped">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Educación</th>
                    <th>Acciones</th>
                </tr>

            </thead>

            <tbody>

                <?php
                while($fila = mysqli_fetch_assoc($resultado)){
                ?>

                <tr>

                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['telefono']; ?></td>
                    <td><?php echo $fila['direccion']; ?></td>
                    <td><?php echo $fila['educacion']; ?></td>

                    <td>

                        <a href="editar_piloto.php?id=<?php echo $fila['id']; ?>"
                        class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <a href="eliminar_piloto.php?id=<?php echo $fila['id']; ?>"
                        class="btn btn-danger btn-sm">
                            Eliminar
                        </a>

                    </td>

                </tr>

                <?php
                }
                ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>