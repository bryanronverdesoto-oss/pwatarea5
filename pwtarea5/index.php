<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido a la Biblioteca Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #5A8DEE, #1E3C72);
            height: 100vh;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }
        .card-custom {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 20px;
            max-width: 550px;
            color: white;
        }
        .btn-glow {
            background-color: #ffc107;
            font-weight: bold;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-glow:hover {
            background-color: #ffca2c;
            transform: scale(1.05);
        }
    </style>
</head>

<body>

    <div class="card-custom shadow-lg">
        <h1 class="mb-3">📚 Biblioteca Online</h1>
        <p class="fs-5 mb-4">
            Bienvenido al sistema de gestión de la Biblioteca.  
            Aquí podrás administrar usuarios, libros y préstamos.
        </p>

        <?php if (!isset($_SESSION["username"])): ?>
            <!-- Botón si NO está logueado -->
            <a href="auth/login.php" class="btn btn-glow btn-lg px-4">Iniciar Sesión</a>
        <?php else: ?>
            <!-- Si ya está logueado -->
            <a href="dashboard/dashboard.php" class="btn btn-success btn-lg px-4">Ir al Panel</a>
            <a href="auth/logout.php" class="btn btn-danger btn-lg px-4 ms-2">Cerrar Sesión</a>
        <?php endif; ?>
    </div>

</body>
</html>
