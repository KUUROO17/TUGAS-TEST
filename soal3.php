<?php
$numbers = [1, 3, 5, 6, 3, 2, 3, 8, 9, 10, 15, 13];

$min = min($numbers);
$max = max($numbers);

$unique = array_unique($numbers);

$missing = [];
for ($i = $min; $i <= $max; $i++) {
    if (!in_array($i, $unique)) {
        $missing[] = $i;
    }
}

print_r($missing);
