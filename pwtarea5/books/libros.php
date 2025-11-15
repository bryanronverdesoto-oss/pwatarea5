<?php
require_once "../config/config.php";
requireRole([1,2,3]);

// Agregar libro
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add'])) {
    $title = $conexion->real_escape_string($_POST['title']);
    $author = $conexion->real_escape_string($_POST['author']);
    $year = (int)$_POST['year'];
    $genre = $conexion->real_escape_string($_POST['genre']);
    $quantity = (int)$_POST['quantity'];

    $conexion->query("INSERT INTO books (title,author,year,genre,quantity)
                      VALUES ('$title','$author',$year,'$genre',$quantity)");
    header("Location: libros.php");
    exit;
}

// Eliminar
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conexion->query("DELETE FROM books WHERE id=$id");
    header("Location: libros.php");
    exit;
}

$books = $conexion->query("SELECT * FROM books");
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Libros</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Libros</h3>
  <a class="btn btn-secondary mb-3" href="../dashboard/dashboard.php">Volver</a>

  <?php if ($_SESSION['role_id'] != 3): // solo admin/biblio pueden añadir ?>
  <div class="card mb-3">
    <div class="card-body">
      <form method="POST" class="row g-2">
        <input type="hidden" name="add" value="1">
        <div class="col-md-4"><input class="form-control" name="title" placeholder="Título" required></div>
        <div class="col-md-3"><input class="form-control" name="author" placeholder="Autor" required></div>
        <div class="col-md-1"><input class="form-control" name="year" type="number" placeholder="Año"></div>
        <div class="col-md-2"><input class="form-control" name="genre" placeholder="Género"></div>
        <div class="col-md-1"><input class="form-control" name="quantity" type="number" value="1" required></div>
        <div class="col-md-1"><button class="btn btn-success w-100">Agregar</button></div>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <table class="table">
        <thead><tr><th>ID</th><th>Título</th><th>Autor</th><th>Año</th><th>Género</th><th>Cant.</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php while($b = $books->fetch_assoc()): ?>
          <tr>
            <td><?= $b['id']?></td>
            <td><?= htmlspecialchars($b['title'])?></td>
            <td><?= htmlspecialchars($b['author'])?></td>
            <td><?= $b['year']?></td>
            <td><?= htmlspecialchars($b['genre'])?></td>
            <td><?= $b['quantity']?></td>
            <td>
              <?php if ($_SESSION['role_id'] != 3): ?>
                <a class="btn btn-sm btn-warning" href="editar_libro.php?id=<?= $b['id']?>">Editar</a>
                <a class="btn btn-sm btn-danger" href="?delete=<?= $b['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
              <?php else: ?>
                -
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div></body></html>
