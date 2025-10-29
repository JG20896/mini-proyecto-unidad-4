<?php
$pageTitle = "Condicionales";
include 'includes/header.php';
include 'includes/menu.php';
?>

<div class="content-section">
    <h2>Estructuras Condicionales en PHP</h2>
    
    <div class="example-box">
        <h3>1. Estructura IF-ELSE</h3>
        <div class="code-block">
            // Ejemplo de if-else<br>
            $edad = 20;<br>
            if ($edad >= 18) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Eres mayor de edad";<br>
            } else {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Eres menor de edad";<br>
            }
        </div>
        <div class="result-box">
            <?php
            $edad = 20;
            if ($edad >= 18) {
                echo "Eres mayor de edad";
            } else {
                echo "Eres menor de edad";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>2. Estructura ELSEIF</h3>
        <div class="code-block">
            // Ejemplo de elseif<br>
            $nota = 85;<br>
            if ($nota >= 90) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Excelente (A)";<br>
            } elseif ($nota >= 80) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Muy bien (B)";<br>
            } elseif ($nota >= 70) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Bien (C)";<br>
            } else {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;echo "Necesita mejorar";<br>
            }
        </div>
        <div class="result-box">
            <?php
            $nota = 85;
            if ($nota >= 90) {
                echo "Excelente (A)";
            } elseif ($nota >= 80) {
                echo "Muy bien (B)";
            } elseif ($nota >= 70) {
                echo "Bien (C)";
            } else {
                echo "Necesita mejorar";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>3. Estructura SWITCH</h3>
        <div class="code-block">
            // Ejemplo de switch<br>
            $dia = "lunes";<br>
            switch ($dia) {<br>
            &nbsp;&nbsp;&nbsp;&nbsp;case "lunes":<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;echo "Inicio de semana";<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;break;<br>
            &nbsp;&nbsp;&nbsp;&nbsp;case "viernes":<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;echo "¡Viernes!";<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;break;<br>
            &nbsp;&nbsp;&nbsp;&nbsp;default:<br>
            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;echo "Día normal";<br>
            }
        </div>
        <div class="result-box">
            <?php
            $dia = "lunes";
            switch ($dia) {
                case "lunes":
                    echo "Inicio de semana";
                    break;
                case "viernes":
                    echo "¡Viernes!";
                    break;
                default:
                    echo "Día normal";
            }
            ?>
        </div>
    </div>

    <div class="example-box">
        <h3>4. Operador Ternario</h3>
        <div class="code-block">
            // Ejemplo de operador ternario<br>
            $temperatura = 25;<br>
            $estado = ($temperatura > 30) ? "Caluroso" : "Agradable";<br>
            echo "El clima está: " . $estado;
        </div>
        <div class="result-box">
            <?php
            $temperatura = 25;
            $estado = ($temperatura > 30) ? "Caluroso" : "Agradable";
            echo "El clima está: " . $estado;
            ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>