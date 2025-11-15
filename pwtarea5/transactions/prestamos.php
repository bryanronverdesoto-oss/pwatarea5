<?php
require_once "../config/config.php";
requireRole([1,2,3]); // todos pueden ver; acciones depende del rol

// Crear préstamo (bibliotecario o lector)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prestar'])) {
    $user_id = (int)$_POST['user_id'];
    $book_id = (int)$_POST['book_id'];
    $date_of_issue = date('Y-m-d');

    $conexion->query("INSERT INTO transactions (user_id,book_id,date_of_issue) VALUES ($user_id,$book_id,'$date_of_issue')");
    // disminuir cantidad
    $conexion->query("UPDATE books SET quantity = quantity - 1 WHERE id=$book_id AND quantity > 0");
    header("Location: prestamos.php");
    exit;
}

// Devolver (solo admin/biblio)
if (isset($_GET['return'])) {
    $tid = (int)$_GET['return'];
    $date = date('Y-m-d');
    $res = $conexion->query("SELECT book_id FROM transactions WHERE id=$tid");
    $r = $res->fetch_assoc();
    $book_id = (int)$r['book_id'];
    $conexion->query("UPDATE transactions SET date_of_return='$date' WHERE id=$tid");
    $conexion->query("UPDATE books SET quantity = quantity + 1 WHERE id=$book_id");
    header("Location: prestamos.php");
    exit;
}

$transactions = $conexion->query("SELECT t.*, u.username, b.title FROM transactions t
                                 JOIN users u ON t.user_id=u.id
                                 JOIN books b ON t.book_id=b.id ORDER BY t.id DESC");
$users = $conexion->query("SELECT id, username FROM users");
$books = $conexion->query("SELECT id, title, quantity FROM books");
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Préstamos</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container mt-5">
  <h3>Préstamos</h3>
  <a class="btn btn-secondary mb-3" href="../dashboard/dashboard.php">Volver</a>

  <?php if ($_SESSION['role_id'] != 3): ?>
  <div class="card mb-3">
    <div class="card-body">
      <form method="POST" class="row g-2">
        <input type="hidden" name="prestar" value="1">
        <div class="col-md-4">
          <select name="user_id" class="form-select" required>
            <?php while($u = $users->fetch_assoc()): ?>
              <option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['username']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-4">
          <select name="book_id" class="form-select" required>
            <?php while($b = $books->fetch_assoc()): ?>
              <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title'])." (".$b['quantity'].")" ?></option>
            <?php endwhile; ?>
          </select>
        </div>

        <div class="col-md-2"><button class="btn btn-success w-100">Prestar</button></div>
      </form>
    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <table class="table">
        <thead><tr><th>ID</th><th>Usuario</th><th>Libro</th><th>Salida</th><th>Retorno</th><th>Acción</th></tr></thead>
        <tbody>
          <?php while($t = $transactions->fetch_assoc()): ?>
            <tr>
              <td><?= $t['id'] ?></td>
              <td><?= htmlspecialchars($t['username']) ?></td>
              <td><?= htmlspecialchars($t['title']) ?></td>
              <td><?= $t['date_of_issue'] ?></td>
              <td><?= $t['date_of_return'] ?? '---' ?></td>
              <td>
                <?php if (!$t['date_of_return'] && ($_SESSION['role_id'] == 1 || $_SESSION['role_id']==2)) : ?>
                  <a class="btn btn-sm btn-primary" href="?return=<?= $t['id'] ?>" onclick="return confirm('Devolver?')">Devolver</a>
                <?php else: echo '-'; endif; ?>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div></body></html>
