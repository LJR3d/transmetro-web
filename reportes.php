<?php

session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

include("conexion.php");

$totalBuses = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM buses")
);

$totalEstaciones = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM estaciones")
);

$totalPilotos = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM pilotos")
);

$totalAlertas = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM alertas")
);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>

    <link rel="stylesheet" href="reportes.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>

<body>

<!-- MENU -->

<div class="sidebar">

    <div class="logo">

        <img src="logo.png" alt="Logo Municipalidad">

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

<!-- CONTENIDO -->

<div class="main-content">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>
            <h1>Módulo de Reportes</h1>
            <p>Visualización y control estadístico del sistema Transmetro</p>
        </div>

        <div class="user-box">

            <i class="bi bi-person-circle"></i>

            <span>
                <?php echo $_SESSION['usuario']; ?>
            </span>

        </div>

    </div>

    <!-- TARJETAS -->

    <div class="cards">

        <div class="card-box">
            <i class="bi bi-bus-front-fill icon"></i>
            <h2><?php echo $totalBuses; ?></h2>
            <p>Buses Registrados</p>
        </div>

        <div class="card-box station">
            <i class="bi bi-building-fill icon"></i>
            <h2><?php echo $totalEstaciones; ?></h2>
            <p>Estaciones Registradas</p>
        </div>

        <div class="card-box pilot">
            <i class="bi bi-person-badge-fill icon"></i>
            <h2><?php echo $totalPilotos; ?></h2>
            <p>Pilotos Registrados</p>
        </div>

        <div class="card-box alert-card">
            <i class="bi bi-exclamation-triangle-fill icon"></i>
            <h2><?php echo $totalAlertas; ?></h2>
            <p>Alertas Registradas</p>
        </div>

    </div>

    <!-- TABLA -->

    <div class="table-section">

        <h2>Resumen General del Sistema</h2>

        <table class="table table-dark table-striped">

            <thead>

                <tr>
                    <th>Módulo</th>
                    <th>Total Registros</th>
                    <th>Estado</th>
                </tr>

            </thead>

            <tbody>

                <tr>
                    <td>Buses</td>
                    <td><?php echo $totalBuses; ?></td>
                    <td>
                        <span class="estado completado">
                            Activo
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>Estaciones</td>
                    <td><?php echo $totalEstaciones; ?></td>
                    <td>
                        <span class="estado completado">
                            Activo
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>Pilotos</td>
                    <td><?php echo $totalPilotos; ?></td>
                    <td>
                        <span class="estado completado">
                            Activo
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>Alertas</td>
                    <td><?php echo $totalAlertas; ?></td>
                    <td>
                        <span class="estado activa">
                            Monitoreando
                        </span>
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

<script src="reportes.js"></script>

</body>
</html>