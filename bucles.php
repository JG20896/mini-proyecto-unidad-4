<?php
$pageTitle = "Bucles";
include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="content-section">
    <h2>Estructuras de Bucles en PHP</h2>
    
    <div class="example-box">
        <h3>1. Bucle FOR</h3>
        <div class="code-block">
            // Ejemplo de bucle for<br>
            for ($i = 1; $i <= 5; $i++) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Número: $i &lt;br&gt;";<br>
            }
        </div>
        <div class="result-box">
            <?php
            for ($i = 1; $i <= 5; $i++) {
                echo "Número: $i <br>";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>2. Bucle WHILE</h3>
        <div class="code-block">
            // Ejemplo de bucle while<br>
            $contador = 1;<br>
            while ($contador <= 3) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Contador: $contador &lt;br&gt;";<br>
            &nbsp;&nbsp;&nbsp;&nbsp;$contador++;<br>
            }
        </div>
        <div class="result-box">
            <?php
            $contador = 1;
            while ($contador <= 3) {
                echo "Contador: $contador <br>";
                $contador++;
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>3. Bucle FOREACH con Arreglo</h3>
        <div class="code-block">
            // Ejemplo de foreach con arreglo<br>
            $frutas = ["Manzana", "Banana", "Naranja", "Uva"];<br>
            foreach ($frutas as $fruta) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "- $fruta &lt;br&gt;";<br>
            }
        </div>
        <div class="result-box">
            <?php
            $frutas = ["Manzana", "Banana", "Naranja", "Uva"];
            foreach ($frutas as $fruta) {
                echo "- $fruta <br>";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>4. Tabla de Multiplicar con FOR</h3>
        <div class="code-block">
            // Tabla de multiplicar del 5<br>
            $numero = 5;<br>
            for ($i = 1; $i <= 10; $i++) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;$resultado = $numero * $i;<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "$numero x $i = $resultado &lt;br&gt;";<br>
            }
        </div>
        <div class="result-box">
            <?php
            $numero = 5;
            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "$numero x $i = $resultado <br>";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>5. Bucle DO-WHILE</h3>
        <div class="code-block">
            // Ejemplo de do-while<br>
            $x = 1;<br>
            do {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Valor: $x &lt;br&gt;";<br>
            &nbsp;&nbsp;&nbsp;&nbsp;$x++;<br>
            } while ($x <= 3);
        </div>
        <div class="result-box">
            <?php
            $x = 1;
            do {
                echo "Valor: $x <br>";
                $x++;
            } while ($x <= 3);
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>