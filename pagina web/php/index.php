<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cursos de Ciberseguridad</title>
    <link rel="stylesheet" href="/styles/style.css">
</head>
<body>
<header>
    <h1>Cursos de Ciberseguridad</h1>
    <nav>
        <a href="index.php">Inicio</a>
        <?php if(isset($_SESSION['usuario'])): ?>
            <a href="dashboard.php">Mis Cursos</a>
            <a href="logout.php">Cerrar sesión</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="registro.php">Registro</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <h2>Aprende a protegerte en el mundo digital</h2>
    <p>Explora nuestros cursos de ciberseguridad y conviértete en un experto.</p>

    <section class="cursos">
        <div class="curso">
            <h3>Fundamentos de Ciberseguridad</h3>
            <p>Conoce los conceptos básicos para proteger tus sistemas.</p>
        </div>
        <div class="curso">
            <h3>Hacking Ético</h3>
            <p>Aprende las técnicas que usan los hackers para proteger sistemas.</p>
        </div>
        <div class="curso">
            <h3>Seguridad en Redes</h3>
            <p>Protege las redes corporativas de ataques y vulnerabilidades.</p>
        </div>
    </section>
</main>
</body>
</html>
