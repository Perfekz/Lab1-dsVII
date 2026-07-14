<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 2</title>
    <link rel="stylesheet" href="../styles.css"> <!-- Enlace al archivo CSS para estilos -->
</head>
<body>
    <h1>Conversor de pulgadas a centímetros</h1>
    <form action="" method="get">
        <label for="pulgadas">Ingrese las pulgadas:</label>
        <input type="number" id="pulgadas" name="pulgadas" step="0.01" required>
        <input type="submit" value="Convertir">
    </form>
    <?php include 'problema2.php'; ?> <!-- Aquí se incluye el archivo PHP que realiza la conversión -->
</body>
</html>