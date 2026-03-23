<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $correo = $_POST["correo"];
    $password = $_POST["password"];
    $id_tipo = $_POST["id_tipo"];

    $sql = "INSERT INTO usuario (nombre_completo, correo, password, id_tipo) 
            VALUES ('$nombre', '$correo', '$password', '$id_tipo')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Usuario registrado correctamente');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="card shadow p-4">
<h4 class="mb-4">Registro de Usuario</h4>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">Nombre Completo</label>
<input type="text" name="nombre" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Correo</label>
<input type="email" name="correo" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Contraseña</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="col-md-6 mb-3">
<label class="form-label">Tipo de Usuario</label>
<select name="id_tipo" class="form-select" required>
<option value="">Seleccione...</option>
<option value="1">Administrador</option>
<option value="2">Operador</option>
<option value="3">Invitado</option>
</select>
</div>

</div>

<button type="submit" class="btn btn-success">
<i class="bi bi-person-plus"></i> Registrar
</button>

<a href="index.html" class="btn btn-secondary">Volver</a>

</form>
</div>
</div>

</body>
</html>