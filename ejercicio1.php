<?php
// Función que genera la primera n cantidad de términos en la serie Fibonacci
function generarFibonacci($n) {
    if ($n <= 0) {
        return "Por favor, ingresa un número mayor que 0.";
    }
    // Si n es 1, devolvemos solo el primer término
    $fibonacci = [0, 1];
    // Si n es 0, devolvemos un arreglo vacío
    if ($n == 1) {
        return [0];
    }
    // Generamos la serie hasta el n-ésimo término
    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }
    // Devolvemos los primeros n términos
    return array_slice($fibonacci, 0, $n);
}

// Ejemplo de uso
print_r(generarFibonacci(10));
?>
