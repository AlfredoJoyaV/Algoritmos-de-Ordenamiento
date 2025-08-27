<?php
function bubbleSortDescList($list): array {
    $n = count($list);
    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($list[$j] < $list[$j + 1]) {
                [$list[$j], $list[$j + 1]] = [$list[$j + 1], $list[$j]];
            }
        }
    }
    return $list;
}
echo"<h1>Ejercicio 1: Problema de Ordenar Lista con Bubble Sort</h1>";
echo "<h3>Escribe un programa que ordene una lista de números de forma descendente utilizando el algoritmo Bubble Sort. La lista puede contener duplicados y valores negativos. Asegúrate de manejar estos casos y muestra la lista antes y después de aplicar el algoritmo.</h3>";
$numeros = [3, -1, 4, 4, -5, 2];
echo "<h4>Antes: </h4>" . implode(", ", $numeros) . "\n";
$ordenados = bubbleSortDescList($numeros);
echo "<h4>Despues: </h4>" . implode(", ", $ordenados) . "\n";

?>