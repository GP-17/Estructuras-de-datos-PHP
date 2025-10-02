<?php
function insertionSort(&$arr) {
    $n = count($arr);
    for ($i = 1; $i < $n; $i++) {
        $key = $arr[$i];
        $j = $i - 1;

        while ($j >= 0 && strcasecmp($arr[$j], $key) > 0) {
            $arr[$j + 1] = $arr[$j];
            $j--;
        }
        $arr[$j + 1] = $key;
    }
}

$nombres = ["Carlos", "ana", "Beatriz", "daniel", "Ana"];
echo "Lista";
print_r($nombres);

insertionSort($nombres);

echo "Alfabético";
print_r($nombres);
?>