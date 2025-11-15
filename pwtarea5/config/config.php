<?php
session_start();

// DATOS DE TU INFINITYFREE
$host = "sql204.infinityfree.com";
$user = "if0_40422503";
$pass = "niMV6S5UPDy4";
$db   = "if0_40422503_library_db";

// Conexión MySQL
$conexion = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión a la base de datos: " . $conexion->connect_error);
}

// PROTECCIÓN DE RUTAS SEGÚN ROL
function requireRole($roles = []) {
    if (!isset($_SESSION['role_id'])) {
        header("Location: ../auth/login.php");
        exit;
    }

    if (!in_array($_SESSION["role_id"], $roles)) {
        echo "Acceso denegado";
        exit;
    }
}
?>
