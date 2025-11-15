<?php
require_once "../config/config.php";
requireRole([1,2]);

if (!isset($_GET['id'])) header("Location: libros.php");
$id = (int)$_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conexion->real_escape_string($_POST['title']);
    $author = $conexion->real_escape_string($_POST['author']);
    $year = (int)$_POST['year'];
    $genre = $conexion->real_escape_string($_POST['genre']);
    $quantity = (int)$_POST['quantity'];

    $conexion->query("UPDATE books SET title='$title', author='$author', year=$year, genre='$genre', quantity=$quantity WHERE id=$id");
    header("Location: libros.php");
    exit;
}

$res = $conexion->query("SELECT * FROM books WHERE id=$id");
$b = $res->fetch_assoc();
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Editar libro</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Editar Libro</h3>
  <form method="POST" class="row g-2">
    <div class="col-md-4"><input class="form-control" name="title" value="<?= htmlspecialchars($b['title'])?>" required></div>
    <div class="col-md-3"><input class="form-control" name="author" value="<?= htmlspecialchars($b['author'])?>" required></div>
    <div class="col-md-1"><input class="form-control" name="year" type="number" value="<?= $b['year']?>"></div>
    <div class="col-md-2"><input class="form-control" name="genre" value="<?= htmlspecialchars($b['genre'])?>"></div>
    <div class="col-md-1"><input class="form-control" name="quantity" type="number" value="<?= $b['quantity']?>" required></div>
    <div class="col-12 mt-2">
      <button class="btn btn-primary">Guardar</button>
      <a class="btn btn-secondary" href="libros.php">Cancelar</a>
    </div>
  </form>
</div></body></html>
