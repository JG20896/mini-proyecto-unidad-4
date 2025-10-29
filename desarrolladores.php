<?php
$pageTitle = "Desarrolladores";
include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="content-section">
    <h2>Información de los Desarrolladores</h2>
    
    <div class="developers-grid">
        <?php
        $desarrolladores = [
            [
                "nombre" => "Jose gabriel Hernandez Perez",
                "control" => "23270690",
                "carrera" => "Ingeniería en Sistemas Computacionales",
                "semestre" => "5° Semestre",
                "email" => "L23270690@tuxtla.tecnm.mx",
                "rol" => "Líder de Proyecto"
            ],
            [
                "nombre" => "Ivan Alexander Perez Ichin",
                "control" => "23270672",
                "carrera" => "Ingeniería en Sistemas Computacionales", 
                "semestre" => "5° Semestre",
                "email" => "L23270672@tuxtla.tecnm.mx",
                "rol" => "Desarrollador Backend"
            ],
            [
                "nombre" => "Ricardo Jordan Escobar Ovando",
                "control" => "23271437",
                "carrera" => "Ingeniería en Sistemas Computacionales",
                "semestre" => "5° Semestre", 
                "email" => "L23271437@tuxtla.tecnm.mx",
                "rol" => "Desarrollador Frontend"
            ],
            [
                "nombre" => "Diego Martinez Gomez",
                "control" => "23271428",
                "carrera" => "Ingeniería en Sistemas Computacionales",
                "semestre" => "5° Semestre",
                "email" => "L23270690@tuxtla.tecnm.mx", 
                "rol" => "Diseñador y Tester"
            ]
        ];
        
        foreach ($desarrolladores as $dev) {
            echo "<div class='developer-card'>";
            echo "<h3>{$dev['nombre']}</h3>";
            echo "<div class='developer-info'>";
            echo "<p><strong>Número de Control:</strong> {$dev['control']}</p>";
            echo "<p><strong>Carrera:</strong> {$dev['carrera']}</p>";
            echo "<p><strong>Semestre:</strong> {$dev['semestre']}</p>";
            echo "<p><strong>Email:</strong> {$dev['email']}</p>";
            echo "<p><strong>Rol en el proyecto:</strong> {$dev['rol']}</p>";
            echo "</div>";
            echo "</div>";
        }
        ?>
    </div>

    <div class="example-box">
        <h3>Resumen del Equipo</h3>
        <?php
        echo "<p><strong>Total de desarrolladores:</strong> " . count($desarrolladores) . "</p>";
        
        // Usando bucles y condicionales para mostrar información del equipo
        $carreras = [];
        foreach ($desarrolladores as $dev) {
            $carrera = $dev['carrera'];
            if (!isset($carreras[$carrera])) {
                $carreras[$carrera] = 0;
            }
            $carreras[$carrera]++;
        }
        
        echo "<p><strong>Distribución por carreras:</strong></p>";
        echo "<ul>";
        foreach ($carreras as $carrera => $cantidad) {
            echo "<li>$carrera: $cantidad desarrollador(es)</li>";
        }
        echo "</ul>";
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>