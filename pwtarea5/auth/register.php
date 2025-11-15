<?php
require_once "../config/config.php";
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conexion->real_escape_string($_POST['username']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = $conexion->real_escape_string($_POST['password']);
    $role_id = (int)$_POST['role_id'];

    $sql = "INSERT INTO users (username,email,password,role_id)
            VALUES ('$username','$email','$password',$role_id)";
    if ($conexion->query($sql)) {
        $message = "Usuario creado. Puedes iniciar sesión.";
    } else {
        $message = "Error: " . $conexion->error;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Registro</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="col-md-6 mx-auto">
    <div class="card p-4">
      <h3>Crear Usuario</h3>
      <?php if($message): ?><div class="alert alert-info"><?= $message ?></div><?php endif; ?>
      <form method="POST">
        <input class="form-control mb-2" name="username" placeholder="Usuario" required>
        <input class="form-control mb-2" name="email" type="email" placeholder="Correo" required>
        <input class="form-control mb-2" name="password" placeholder="Contraseña" required>
        <select class="form-select mb-2" name="role_id">
          <option value="1">Administrador</option>
          <option value="2">Bibliotecario</option>
          <option value="3">Lector</option>
        </select>
        <button class="btn btn-success w-100">Crear</button>
      </form>
      <a class="d-block mt-2" href="login.php">Volver al login</a>
    </div>
  </div>
</div>
</body>
</html>
