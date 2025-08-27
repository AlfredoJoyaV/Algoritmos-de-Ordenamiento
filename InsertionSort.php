<?php
function insertionSortList(array $list): array {
    for ($i = 1; $i < count($list); $i++) {
        $key = $list[$i];
        $j = $i - 1;
        while ($j >= 0 && strcasecmp($list[$j], $key) > 0) {
            $list[$j + 1] = $list[$j];
            $j--;
        }
        $list[$j + 1] = $key;
    }
    return $list;
}

echo "<h1>Ejercicio 3: Problema de Ordenar Lista con Insertion Sort</h1>";
echo "<h3>Crea un script que ordene una lista de nombres en orden alfabético utilizando el algoritmo Insertion Sort. Muestra la lista antes y después de aplicar el algoritmo.</h3>";
$names = ["Fernando", "Ingri", "Dinora", "Juan", "Armando"];
echo "<h4>Antes: </h4>" . implode(", ", $names) . "\n";
$order = insertionSortList($names);
echo "<h4>Despues: </h4>" . implode(", ", $order) . "\n";

?>