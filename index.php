<?php
$pageTitle = "Inicio";
include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="content-section">
    <div class="welcome-message">
        <h2>¡Bienvenido al Mini Proyecto Unidad 4!</h2>
        <p>Fecha actual: <?php echo date('d/m/Y'); ?></p>
        <p>Hora actual: <?php echo date('H:i:s'); ?></p>
    </div>

    <div class="example-box">
        <h3>Información del Proyecto</h3>
        <?php
        // Información del equipo
        $desarrolladores = [
            ["nombre" => "Jose Gabriel Hernandez Perez", "control" => "23270690"],
            ["nombre" => "Ivan Alexander Perez Ichin", "control" => "23270672"],
            ["nombre" => "Ricardo Jordan Escobar Ovando", "control" => "23271437"],
            ["nombre" => "Diego Martinez Gomez", "control" => "23271428"],
        ];
        
        echo "<p><strong>Equipo desarrollador (4 integrantes):</strong></p>";
        echo "<ul>";
        foreach ($desarrolladores as $dev) {
            echo "<li>{$dev['nombre']} - No. Control: {$dev['control']}</li>";
        }
        echo "</ul>";
        
        $archivos = scandir('.');
        $numArchivos = count($archivos) - 2;
        $numPHP = count(array_filter($archivos, function($archivo) {
            return pathinfo($archivo, PATHINFO_EXTENSION) === 'php';
        }));
        
        echo "<p>Número total de archivos: <strong>$numArchivos</strong></p>";
        echo "<p>Archivos PHP: <strong>$numPHP</strong></p>";
        echo "<p>Versión de PHP: <strong>" . phpversion() . "</strong></p>";
        ?>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <h3>Condicionales</h3>
            <p>Aprende a usar if, else, elseif y switch para tomar decisiones en tu código.</p>
            <a href="condicionales.php" class="btn-link">Ver ejemplos →</a>
        </div>
        <div class="feature-card">
            <h3>Bucles</h3>
            <p>Domina for, while y foreach para automatizar tareas repetitivas.</p>
            <a href="bucles.php" class="btn-link">Ver ejemplos →</a>
        </div>
        <div class="feature-card">
            <h3>Arreglos</h3>
            <p>Trabaja con arreglos indexados, asociativos y multidimensionales.</p>
            <a href="arreglos.php" class="btn-link">Ver ejemplos →</a>
        </div>
        <div class="feature-card">
            <h3>Desarrolladores</h3>
            <p>Conoce al equipo de 4 desarrolladores del proyecto.</p>
            <a href="desarrolladores.php" class="btn-link">Conocer equipo →</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>