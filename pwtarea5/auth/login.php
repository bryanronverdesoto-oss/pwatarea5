<?php
require_once "../config/config.php";

$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conexion->real_escape_string($_POST['email']);
    $password = $conexion->real_escape_string($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $res = $conexion->query($sql);

    if ($res && $res->num_rows === 1) {
        $user = $res->fetch_assoc();
        $_SESSION['username'] = $user['username'];
        $_SESSION['role_id'] = (int)$user['role_id'];
        $_SESSION['user_id'] = (int)$user['id'];
        header("Location: ../dashboard/dashboard.php");
        exit;
    } else {
        $message = "Credenciales incorrectas";
    }
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4">
        <h3 class="mb-3">Iniciar Sesión</h3>

        <?php if($message): ?>
          <div class="alert alert-danger"><?= $message ?></div>
        <?php endif; ?>

        <form method="POST">
          <div class="mb-2">
            <input type="email" name="email" class="form-control" placeholder="Correo" required>
          </div>
          <div class="mb-2">
            <input type="text" name="password" class="form-control" placeholder="Contraseña" required>
          </div>
          <button class="btn btn-primary w-100">Ingresar</button>
        </form>

        <hr>
        <a href="register.php">Crear cuenta (solo si la necesitas)</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
