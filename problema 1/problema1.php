<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 1</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Enlace al archivo CSS para estilos -->
</head>
<body>
    <h1>Área y perímetro de un círculo</h1>
    <form action="" method="post">
        <label for="radio">Ingrese el radio del círculo:</label>
        <input type="number" id="radio" name="radio" step="0.01" required>
        <input type="submit" value="Calcular">
    </form>
    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") { // Verificar si se ha enviado el formulario
            $radio = $_POST["radio"];
            $area = pi() * pow($radio, 2);
            $perimetro = 2 * pi() * $radio;
            echo "<p>El área del círculo es: " . number_format($area, 2) . "</p>";
            echo "<p>El perímetro del círculo es: " . number_format($perimetro, 2) . "</p>";
        }
    ?>
</body>
</html>