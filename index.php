<?php 
    include 'config/config.php';
    //include BASE_PATH . '/backend/datos_usuario.php'; 
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HISALTEC PERÚ | Electrónica y Mecatrónica</title>

    <!-- Meta descripción (mejora SEO) -->
    <meta name="description" content="HISALTEC PERÚ ofrece soluciones en electrónica y mecatrónica, productos y servicios técnicos de alta calidad.">

    <!-- Enlace a CSS -->
    <link rel="stylesheet" href="./assets/css/estiloPrincipal.css">

    <!-- Favicon -->
    <!--<link rel="icon" href="assets/img/favicon.png" type="image/png">-->
</head>
<body>

    <header class="header">
        <div class="menuNavegacion">
            <nav class="contenedorMenu">
                <ul>
                    <li><a href="<?= BASE_URL . '/'?>">Inicio</a></li>
                    <li><a href="<?= BASE_URL . '/productos'?>">Productos</a></li>
                    <li><a href="<?= BASE_URL . '/sobre_nosotros'?>">Sobre nosotros</a></li>
                    <li><a href="<?= BASE_URL . '/preguntas_frecuentes'?>">Preguntas frecuentes</a></li>
                    <li><a href="<?= BASE_URL . '/contacto'?>">Contacto</a></li>
                    <li><a href="<?= BASE_URL . '/blog'?>">Blog</a></li>
                </ul>
            </nav>
        </div>
    </header>


    <!--<aside class="sidebar">
        <nav>
            <ul>
                <li><a href="#home">Inicio</a></li>
                <li><a href="#about">Nosotros</a></li>
                <li><a href="#products">Productos</a></li>
                <li><a href="#contact">Contacto</a></li>
            </ul>
        </nav>
    </aside>-->

    <main class="contenido">
        <?php
            echo "<p>Bienvenido a HISALTEC PERÚ. Página de ejemplo con PHP.</p>";
        ?>
    </main>

    <footer class="site-footer">
        <p>&copy; 2025 HISALTEC PERÚ — Todos los derechos reservados</p>
    </footer>

    <script src="script.js" defer></script>
</body>
</html>
