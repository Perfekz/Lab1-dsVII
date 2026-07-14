<?php
    if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["pulgadas"])) {
        $pulgadas = $_GET["pulgadas"];
        $centimetros = $pulgadas * 2.54;
        echo "<p>$pulgadas pulgadas equivalen a $centimetros centímetros.</p>";
    }
?>