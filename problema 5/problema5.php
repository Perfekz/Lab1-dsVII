<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 5</title>
    <link rel="stylesheet" href="../styles.css">
</head>
<body>
    <?php 
    $Nombre = $_REQUEST["nombre"];
    $NombreFiltrado = preg_replace("/[^a-zA-Z\s]/", "", $Nombre); // Elimina caracteres no alfabéticos y espacios
    $NombreFiltrado = ucwords(strtolower(trim($NombreFiltrado))); // Elimina espacios adicionales y convierte a mayúscula la primera letra de cada palabra
    echo "El nombre es: " . $NombreFiltrado . "<br>";

    $Edad = $_POST["edad"];
    $EdadFiltrada = trim($Edad); // Elimina caracteres espacios adicionales

    if (isset($EdadFiltrada) and is_numeric($EdadFiltrada)) { // Se verifica si el dato es numérico y si está definido
        if ($EdadFiltrada >= 18) {
            echo "Usted puede votar en las próximas elecciones 2028";
        } else if ($EdadFiltrada < 18 and $EdadFiltrada >= 0) {
            echo "Usted no es mayor de edad";
        } else {
            echo "La edad ingresada no es válida. Por favor, ingrese un número positivo.";
        }
    } else {
        echo "La edad ingresada no es válida. Por favor, ingrese un número.";
    }
?>
</body>
</html>