<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $expression = $_POST["expression"];
        
        // sanitización básica que solo permite numeros y operadores
        if (preg_match('/^[0-9+\-*\/().]+$/', $expression)) {
            eval("\$result = {$expression};");
            echo $result;
        } else {
            echo "Error";
        }
    }
?>