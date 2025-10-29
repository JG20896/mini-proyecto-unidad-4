<nav class="main-nav">
    <ul>
        <li><a href="index.php" <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'class="active"' : ''; ?>>Inicio</a></li>
        <li><a href="condicionales.php" <?php echo basename($_SERVER['PHP_SELF']) == 'condicionales.php' ? 'class="active"' : ''; ?>>Condicionales</a></li>
        <li><a href="bucles.php" <?php echo basename($_SERVER['PHP_SELF']) == 'bucles.php' ? 'class="active"' : ''; ?>>Bucles</a></li>
        <li><a href="arreglos.php" <?php echo basename($_SERVER['PHP_SELF']) == 'arreglos.php' ? 'class="active"' : ''; ?>>Arreglos</a></li>
        <li><a href="desarrolladores.php" <?php echo basename($_SERVER['PHP_SELF']) == 'desarrolladores.php' ? 'class="active"' : ''; ?>>Desarrolladores</a></li>
    </ul>
</nav>