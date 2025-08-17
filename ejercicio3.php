<?php
// Función que verifica si una cadena es palíndromo
function esPalindromo($texto) {
    // Convertimos a minúsculas y eliminamos espacios y signos
    $limpio = strtolower(preg_replace("/[^A-Za-z0-9]/", "", $texto));

    // Comparamos la cadena con su reverso
    return $limpio === strrev($limpio);
}

// Ejemplo de uso
$cadena = "Anita lava la tina";
echo "\"$cadena\"" . (esPalindromo($cadena) ? " es un palíndromo" : " no es un palíndromo");
?>
