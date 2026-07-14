<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 6</title>
    <link rel="stylesheet" href="problema6.css">
</head>
<script src="problema6.js"></script> <!-- incluye el código JavaScript para manejar la interacción de la calculadora -->
<body>
    <h1>Calculadora por Erick Hou</h1>
    <div class="calculadoraTotal">
        <div class="resultado" id="resultado">
            <!-- aquí se mostrará el resultado de las operaciones -->
        </div>
        <div class="upperCalc">
            <div class="numpad">
                <div class="boton" onclick="escribir('7')">
                    7
                </div>
                <div class="boton" onclick="escribir('8')">
                    8
                </div>
                <div class="boton" onclick="escribir('9')">
                    9
                </div>
                <div class="boton" onclick="escribir('4')">
                    4
                </div>
                <div class="boton" onclick="escribir('5')">
                    5
                </div>
                <div class="boton" onclick="escribir('6')">
                    6
                </div>
                <div class="boton" onclick="escribir('1')">
                    1
                </div>
                <div class="boton" onclick="escribir('2')">
                    2
                </div>
                <div class="boton" onclick="escribir('3')">
                    3
                </div>
            </div>
            <div class="operaciones">
                <div class="boton" onclick="escribir('+')">
                     +
                </div>
                <div class="boton" onclick="escribir('-')">
                    -
                </div>
                <div class="boton" onclick="escribir('*')">
                    *
                </div>
            </div>
        </div>
        <div class="lowerCalc">
            <div class="boton" onclick="escribir('0')">
                0
            </div>
            <div class="boton" onclick="escribir('.')">
                .
            </div>
            <div class="boton" onclick="limpiar()">
                C
            </div>
            <div class="botonIgual" onclick="calcular()">
                =
            </div>
        </div>
    </div>
    <?php include 'calculadora.php'; ?> <!-- incluye el código PHP para procesar la expresión -->
</body>
</html>