<?php
session_start();

if(!isset($_SESSION['usuario'])){

    header("Location: login.php");
    exit();

}
include("conexion.php");

$buses = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM buses")
);

$estaciones = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM estaciones")
);

$pilotos = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pilotos")
);

$alertas = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM alertas WHERE estado='Activa'")
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Transmetro</title>

    <link rel="stylesheet" href="dashboard.css">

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
            <h1>Panel de Inicio</h1>
            <p>Gestión de Transmetro Guatemala</p>
        </div>

        <div class="user-box">
             <i class="bi bi-person-circle"></i>

            <span>
                 <?php echo $_SESSION['usuario']; ?>
            </span>

             <a href="logout.php"
            class="btn btn-danger btn-sm">

             Salir

             </a>
            
        </div>

    </div>

    <div class="cards">

        <div class="card-box">

            <i class="bi bi-bus-front-fill icon"></i>

            <h3><?php echo $buses; ?></h3>

            <p>Buses Registrados</p>

        </div>

        <div class="card-box">

            <i class="bi bi-building-fill icon"></i>

            <h3><?php echo $estaciones; ?></h3>

            <p>Estaciones Registradas</p>

        </div>

        <div class="card-box">

            <i class="bi bi-person-fill icon"></i>

            <h3><?php echo $pilotos; ?></h3>

            <p>Pilotos Registrados</p>

        </div>

        <div class="card-box alert-card">

            <i class="bi bi-exclamation-triangle-fill icon"></i>

            <h3><?php echo $alertas; ?></h3>

            <p>Alertas Activas</p>

        </div>

    </div>

    <div class="map-section">

        <h2>Mapa de Rutas</h2>

        <iframe
        src="https://www.google.com/maps/d/embed?mid=1OHKGTQ0nKQ1PNmE30sQIxY_gMR_JTdQ&ehbc=2E312F"
        width="100%"
        height="500">
        </iframe>

    </div>

    <div class="table-section">

        <h2>Últimas Alertas</h2>

        <table class="table table-dark table-striped">

            <thead>

                <tr>
                    <th>Estación</th>
                    <th>Descripción</th>
                    <th>Nivel</th>
                    <th>Estado</th>
                </tr>

            </thead>

            <tbody>

                <?php

                $resultado = mysqli_query(
                    $conn,
                    "SELECT * FROM alertas ORDER BY id DESC LIMIT 5"
                );

                while($fila = mysqli_fetch_assoc($resultado))
                {

                ?>

                <tr>

                    <td><?php echo $fila['estacion']; ?></td>

                    <td><?php echo $fila['descripcion']; ?></td>

                    <td><?php echo $fila['nivel']; ?></td>

                    <td><?php echo $fila['estado']; ?></td>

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