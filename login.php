<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Transmetro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    font-family:'Segoe UI',sans-serif;
}

.login-box{

    width:400px;

    background:white;

    padding:40px;

    border-radius:20px;

    box-shadow:0 0 20px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:30px;
    color:#059669;
}

.btn-login{
    background:#059669;
    color:white;
    width:100%;
}

.btn-login:hover{
    background:#047857;
    color:white;
}

</style>

</head>
<body>

<div class="login-box">

    <h2>Transmetro</h2>

    <form action="validar.php" method="POST">

        <div class="mb-3">

            <label>Usuario</label>

            <input
            type="text"
            name="usuario"
            class="form-control"
            required>

        </div>

        <div class="mb-3">

            <label>Contraseña</label>

            <input
            type="password"
            name="password"
            class="form-control"
            required>

        </div>

        <button class="btn btn-login">

            Ingresar

        </button>

    </form>

</div>

</body>
</html>