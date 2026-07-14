let expression = "";

function escribir(valor) {
    expression += valor;
    document.getElementById("resultado").innerHTML = expression;
}

function calcular() {
    fetch("calculadora.php", { // Hace fetch a un archivo PHP que evalúa la expresión
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "expression=" + encodeURIComponent(expression)
    })
    .then(response => response.text())
    .then(result => {
        document.getElementById("resultado").innerHTML = result;
        expression = result; // Actualiza la expresión con el resultado para permitir cálculos continuos
    });
}

function limpiar() {
    expression = "";
    document.getElementById("resultado").innerHTML = "";     
}