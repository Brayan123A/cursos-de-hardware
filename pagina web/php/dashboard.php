<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario</title>
    <link rel="stylesheet" href="/styles/style.css">
</head>
<body>
<header>
    <h1>Bienvenido, <?php echo $_SESSION['usuario']; ?> 👋</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
</header>

<main>
    <h2>Tus cursos disponibles</h2>
    <ul>
        <li>🔐 Fundamentos de Ciberseguridad</li>
        <li>💻 Hacking Ético</li>
        <li>🌐 Seguridad en Redes</li>
    </ul>
</main>
</body>
</html>
