<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Proyecto Unidad 4 - <?php echo $pageTitle ?? 'Inicio'; ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Mini Proyecto Unidad 4 - Estructuras PHP</h1>
            <p>Ejemplos prácticos de condicionales, bucles y arreglos</p>
            <div class="developers-info">
                <h3>Desarrolladores:</h3>
                <div class="developers-list">
                    <?php
                    $desarrolladores = [
                        ["nombre" => "Jose Gabriel Hernandez Perez", "control" => "23270690"],
                        ["nombre" => "Ivan Alexander Perez Ichin", "control" => "23270672"],
                        ["nombre" => "Ricardo Jordan Escobar Ovando", "control" => "23271437"],
                        ["nombre" => "Diego Martinez Gomez", "control" => "23271428"],
                    ];
                    
                    foreach ($desarrolladores as $dev) {
                        echo "<div class='developer'>";
                        echo "<strong>{$dev['nombre']}</strong> - No. Control: {$dev['control']}";
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </header>