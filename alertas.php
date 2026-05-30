<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

include("conexion.php");

/* ALERTAS */
$resultado = mysqli_query($conn, "SELECT * FROM alertas");

/* ESTACIONES DINÁMICAS */
$estaciones = mysqli_query($conn, "SELECT * FROM estaciones");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Gestión de Alertas</title>

<link rel="stylesheet" href="alertas.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">
        <img src="logo.png" alt="Logo">
        <h2>Transmetro</h2>
    </div>

    <ul>
        <li><a href="dashboard.php"><i class="bi bi-speedometer2"></i> Inicio</a></li>
        <li><a href="buses.php"><i class="bi bi-bus-front"></i> Buses</a></li>
        <li><a href="estaciones.php"><i class="bi bi-building"></i> Estaciones</a></li>
        <li><a href="pilotos.php"><i class="bi bi-person"></i> Pilotos</a></li>
        <li><a href="alertas.php"><i class="bi bi-exclamation-triangle"></i> Alertas</a></li>
        <li><a href="reportes.php"><i class="bi bi-file-earmark-bar-graph"></i> Reportes</a></li>
    </ul>

</div>

<!-- CONTENIDO -->
<div class="main-content">

    <!-- TOPBAR -->
    <div class="topbar">

        <div>
            <h1>Gestión de Alertas</h1>
            <p>Administración y monitoreo de alertas Transmetro</p>
        </div>

        <div class="user-box">
            <i class="bi bi-person-circle"></i>
            <span>Administrador</span>
        </div>

    </div>

    <!-- FORMULARIO -->
    <div class="form-container">

        <h2>Crear Nueva Alerta</h2>

        <form class="form-section" action="guardar_alerta.php" method="POST">

            <!-- ESTACIONES DINÁMICAS -->
            <select name="estacion" id="estacion" required>
                <option value="">Seleccione estación</option>

                <?php while($e = mysqli_fetch_assoc($estaciones)) { ?>
                    <option value="<?= $e['nombre']; ?>">
                        <?= $e['nombre']; ?>
                    </option>
                <?php } ?>

            </select>

            <input type="text" name="descripcion" id="descripcion"
                   placeholder="Descripción de alerta" required>

            <select name="nivel" id="nivel">
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
            </select>

            <button type="submit" class="btn btn-danger">
                Crear Alerta
            </button>

        </form>

    </div>

    <!-- TABLA -->
    <div class="table-section">

        <h2>Listado de Alertas</h2>

        <table class="table table-dark table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Estación</th>
                    <th>Descripción</th>
                    <th>Nivel</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php while($fila = mysqli_fetch_assoc($resultado)){ ?>

                <tr>
                    <td><?= $fila['id']; ?></td>
                    <td><?= $fila['estacion']; ?></td>
                    <td><?= $fila['descripcion']; ?></td>
                    <td><?= $fila['nivel']; ?></td>
                    <td><?= $fila['estado']; ?></td>

                    <td>
                        <a href="editar_alerta.php?id=<?= $fila['id']; ?>"
                           class="btn btn-warning btn-sm">
                            Editar
                        </a>

                        <a href="eliminar_alerta.php?id=<?= $fila['id']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('¿Seguro que quieres eliminar esta alerta?')">
                            Eliminar
                        </a>
                    </td>
                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>