<?php
function bubbleSortDesc(&$arr) {
    $n = count($arr);
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            if ($arr[$j] < $arr[$j + 1]) {
                $temp = $arr[$j];
                $arr[$j] = $arr[$j + 1];
                $arr[$j + 1] = $temp;
            }
        }
    }
}

$numeros = [3, -1, 4, 4, 0, -5, 10, 3];
echo "Lista";
print_r($numeros);

bubbleSortDesc($numeros);

echo "Descendente";
print_r($numeros);
?>