<?php
// Función que determina si un número es primo
function esPrimo($numero) {
    if ($numero <= 1) {
        return false; // 0 y 1 no son primos
    }

    // Verificamos si tiene divisores además de 1 y sí mismo
    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) {
            return false;
        }
    }

    return true;
}

// Ejemplo de uso
$numero = 17;
echo $numero . (esPrimo($numero) ? " es primo" : " no es primo");
?>
