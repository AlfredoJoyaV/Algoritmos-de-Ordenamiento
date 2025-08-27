<?php

function mergeSortList(array $list){
    if (count($list) <= 1) return $list;

    $middle = intdiv(count($list), 2);
    $left = mergeSortList(array_slice($list, 0, $middle));
    $right = mergeSortList(array_slice($list, $middle));

    return merge($left, $right);
}

function merge(array $left, array $right): array {
    $result = [];
    while ($left && $right) {
        if (strcasecmp($left[0], $right[0]) <= 0) {
            $result[] = array_shift($left);
        } else {
            $result[] = array_shift($right);
        }
    }
    return array_merge($result, $left, $right);
}

echo "<h1>Ejercicio 2: Problema de Ordenar Lista con Merge Sort</h1>";
echo "<h2>Implementa una función que ordene una lista de palabras alfabéticamente utilizando el algoritmo Merge Sort. Muestra la lista antes y después de aplicar el algoritmo</h2>";
$str = ["Leon", "Tigre", "El Salvador", "Luffy", "Zoro"];
echo "<h4>Antes: </h4>" . implode(", ", $str) . "\n";
$order = mergeSortList($str);
echo "<h4>Despues: </h4>" . implode(", ", $order) . "\n";


?>