<?php
$pageTitle = "Arreglos";
include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="content-section">
    <h2>Arreglos en PHP</h2>
    
    <div class="example-box">
        <h3>1. Arreglo Indexado</h3>
        <div class="code-block">
            // Arreglo indexado de colores<br>
            $colores = ["Rojo", "Verde", "Azul", "Amarillo"];<br>
            echo "Número de colores: " . count($colores);
        </div>
        <div class="result-box">
            <?php
            $colores = ["Rojo", "Verde", "Azul", "Amarillo"];
            echo "Número de colores: " . count($colores) . "<br>";
            echo "Colores disponibles: " . implode(", ", $colores);
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>2. Arreglo Asociativo</h3>
        <div class="code-block">
            // Arreglo asociativo de estudiante<br>
            $estudiante = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;"nombre" => "Juan Pérez",<br>
            &nbsp;&nbsp;&nbsp;&nbsp;"edad" => 20,<br>
            &nbsp;&nbsp;&nbsp;&nbsp;"carrera" => "Ingeniería",<br>
            &nbsp;&nbsp;&nbsp;&nbsp;"promedio" => 8.5<br>
            ];
        </div>
        <div class="result-box">
            <?php
            $estudiante = [
                "nombre" => "Juan Pérez",
                "edad" => 20,
                "carrera" => "Ingeniería",
                "promedio" => 8.5
            ];
            
            foreach ($estudiante as $clave => $valor) {
                echo ucfirst($clave) . ": $valor<br>";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>3. Arreglo Multidimensional</h3>
        <div class="code-block">
            // Arreglo multidimensional de productos<br>
            $productos = [<br>
            &nbsp;&nbsp;&nbsp;&nbsp;["id" => 1, "nombre" => "Laptop", "precio" => 1200],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;["id" => 2, "nombre" => "Mouse", "precio" => 25],<br>
            &nbsp;&nbsp;&nbsp;&nbsp;["id" => 3, "nombre" => "Teclado", "precio" => 45]<br>
            ];
        </div>
        <div class="result-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $productos = [
                        ["id" => 1, "nombre" => "Laptop", "precio" => 1200],
                        ["id" => 2, "nombre" => "Mouse", "precio" => 25],
                        ["id" => 3, "nombre" => "Teclado", "precio" => 45]
                    ];
                    
                    foreach ($productos as $producto) {
                        $estado = ($producto["precio"] > 1000) ? "Premium" : "Estándar";
                        echo "<tr>
                                <td>{$producto['id']}</td>
                                <td>{$producto['nombre']}</td>
                                <td>\${$producto['precio']}</td>
                                <td>$estado</td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="example-box">
        <h3>4. Funciones de Arreglos</h3>
        <div class="code-block">
            // Funciones comunes de arreglos<br>
            $numeros = [10, 5, 8, 3, 15];<br>
            sort($numeros); // Ordenar<br>
            array_push($numeros, 20); // Agregar elemento<br>
            $ultimo = array_pop($numeros); // Eliminar último
        </div>
        <div class="result-box">
            <?php
            $numeros = [10, 5, 8, 3, 15];
            echo "Arreglo original: " . implode(", ", $numeros) . "<br>";
            
            sort($numeros);
            echo "Ordenado: " . implode(", ", $numeros) . "<br>";
            
            array_push($numeros, 20);
            echo "Con 20 agregado: " . implode(", ", $numeros) . "<br>";
            
            $ultimo = array_pop($numeros);
            echo "Sin el último elemento ($ultimo): " . implode(", ", $numeros);
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>5. Combinando Condicionales y Bucles con Arreglos</h3>
        <div class="code-block">
            // Filtrar números pares de un arreglo<br>
            $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];<br>
            $pares = [];<br>
            foreach ($numeros as $numero) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;if ($numero % 2 == 0) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;$pares[] = $numero;<br>
            &nbsp;&nbsp;&nbsp;&nbsp;}<br>
            }
        </div>
        <div class="result-box">
            <?php
            $numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
            $pares = [];
            
            foreach ($numeros as $numero) {
                if ($numero % 2 == 0) {
                    $pares[] = $numero;
                }
            }
            
            echo "Números originales: " . implode(", ", $numeros) . "<br>";
            echo "Números pares: " . implode(", ", $pares);
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>