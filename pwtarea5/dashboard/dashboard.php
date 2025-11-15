<?php
require_once "../config/config.php";

// Si no ha iniciado sesión redirige
if (!isset($_SESSION['username'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Panel</h2>
    <div>
      <span class="me-3">Hola, <?= htmlspecialchars($_SESSION['username']) ?></span>
      <a class="btn btn-sm btn-danger" href="../auth/logout.php">Cerrar sesión</a>
    </div>
  </div>

  <?php if ($_SESSION['role_id'] == 1): // Admin ?>
    <div class="mb-3">
      <a class="btn btn-primary" href="../users/gestionar_usuarios.php">Gestionar Usuarios</a>
      <a class="btn btn-secondary" href="../books/libros.php">Gestionar Libros</a>
      <a class="btn btn-info" href="../transactions/prestamos.php">Ver Préstamos</a>
    </div>
  <?php elseif ($_SESSION['role_id'] == 2): // Bibliotecario ?>
    <div class="mb-3">
      <a class="btn btn-secondary" href="../books/libros.php">Gestionar Libros</a>
      <a class="btn btn-info" href="../transactions/prestamos.php">Gestionar Préstamos</a>
    </div>
  <?php else: // Lector ?>
    <div class="mb-3">
      <a class="btn btn-success" href="../books/libros.php">Ver Catálogo</a>
      <a class="btn btn-info" href="../transactions/prestamos.php">Mis Préstamos</a>
    </div>
  <?php endif; ?>

</div>
</body>
</html>
