<?php
require_once "../config/config.php";
requireRole([1]);

if (!isset($_GET['id'])) {
    header("Location: gestionar_usuarios.php");
    exit;
}
$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conexion->real_escape_string($_POST['username']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = $conexion->real_escape_string($_POST['password']);
    $role_id = (int)$_POST['role_id'];

    $conexion->query("UPDATE users SET username='$username', email='$email', password='$password', role_id=$role_id WHERE id=$id");
    header("Location: gestionar_usuarios.php");
    exit;
}

$res = $conexion->query("SELECT * FROM users WHERE id=$id");
$user = $res->fetch_assoc();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar Usuario</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Editar Usuario</h3>
  <form method="POST" class="row g-2">
    <div class="col-md-4"><input class="form-control" name="username" value="<?= htmlspecialchars($user['username']) ?>" required></div>
    <div class="col-md-4"><input class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required></div>
    <div class="col-md-2"><input class="form-control" name="password" value="<?= htmlspecialchars($user['password']) ?>" required></div>
    <div class="col-md-2">
      <select name="role_id" class="form-select">
        <option value="1" <?= $user['role_id']==1 ? 'selected' : '' ?>>Administrador</option>
        <option value="2" <?= $user['role_id']==2 ? 'selected' : '' ?>>Bibliotecario</option>
        <option value="3" <?= $user['role_id']==3 ? 'selected' : '' ?>>Lector</option>
      </select>
    </div>
    <div class="col-12 mt-2">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="gestionar_usuarios.php">Cancelar</a>
    </div>
  </form>
</div>
</body>
</html>
