<?php

$numbers = $_POST['values'];

function printArrayNoKeys($arr, $title)
{
    echo "<h3>$title (no keys)</h3>";

    foreach ($arr as $value) {
        echo $value . " ";
    }

    echo "<br>";
}

function printArrayWithKeys($arr, $title)
{
    echo "<h3>$title (with keys)</h3>";

    foreach ($arr as $key => $value) {
        echo "[" . $key . "] = " . $value . "<br>";
    }
}

printArrayNoKeys($numbers, "Original array");
printArrayWithKeys($numbers, "Original array");

unset($numbers[1]);
unset($numbers[3]);

printArrayNoKeys($numbers, "After deleting two elements");
printArrayWithKeys($numbers, "After deleting two elements");

$numbers = array_values($numbers);

printArrayNoKeys($numbers, "After removing gaps");
printArrayWithKeys($numbers, "After removing gaps");

$asc = $numbers;
sort($asc);

printArrayNoKeys($asc, "Sorted ascending");
printArrayWithKeys($asc, "Sorted ascending");

$desc = $numbers;
rsort($desc);

printArrayNoKeys($desc, "Sorted descending");
printArrayWithKeys($desc, "Sorted descending");

$byValue = $numbers;
asort($byValue);

printArrayNoKeys($byValue, "Sorted by value keep keys");
printArrayWithKeys($byValue, "Sorted by value keep keys");

$byKey = $numbers;
ksort($byKey);

printArrayNoKeys($byKey, "Sorted by keys");
printArrayWithKeys($byKey, "Sorted by keys");

?>