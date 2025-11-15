<?php
require_once "../config/config.php";
requireRole([1]); // Solo admin

// Agregar
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar'])) {
    $username = $conexion->real_escape_string($_POST['username']);
    $email = $conexion->real_escape_string($_POST['email']);
    $password = $conexion->real_escape_string($_POST['password']);
    $role_id = (int)$_POST['role_id'];

    $conexion->query("INSERT INTO users (username,email,password,role_id)
                      VALUES ('$username','$email','$password',$role_id)");
    header("Location: gestionar_usuarios.php");
    exit;
}

// Eliminar
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conexion->query("DELETE FROM users WHERE id=$id");
    header("Location: gestionar_usuarios.php");
    exit;
}

$usuarios = $conexion->query("SELECT users.*, roles.name AS role_name
                              FROM users JOIN roles ON users.role_id = roles.id");
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Gestionar Usuarios</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Gestionar Usuarios</h3>
  <a class="btn btn-secondary mb-3" href="../dashboard/dashboard.php">Volver</a>

  <div class="card mb-3">
    <div class="card-body">
      <form method="POST" class="row g-2">
        <input type="hidden" name="agregar" value="1">
        <div class="col-md-3"><input class="form-control" name="username" placeholder="Usuario" required></div>
        <div class="col-md-3"><input type="email" class="form-control" name="email" placeholder="Correo" required></div>
        <div class="col-md-3"><input class="form-control" name="password" placeholder="Contraseña" required></div>
        <div class="col-md-2">
          <select name="role_id" class="form-select">
            <option value="1">Administrador</option>
            <option value="2">Bibliotecario</option>
            <option value="3">Lector</option>
          </select>
        </div>
        <div class="col-md-1">
          <button class="btn btn-success w-100">Agregar</button>
        </div>
      </form>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <table class="table table-striped">
        <thead><tr><th>ID</th><th>Usuario</th><th>Email</th><th>Rol</th><th>Contraseña</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php while ($u = $usuarios->fetch_assoc()): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
            <td><?= htmlspecialchars($u['role_name']) ?></td>
            <td><?= htmlspecialchars($u['password']) ?></td>
            <td>
              <a class="btn btn-sm btn-warning" href="editar_usuario.php?id=<?= $u['id'] ?>">Editar</a>
              <a class="btn btn-sm btn-danger" href="?delete=<?= $u['id'] ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>
