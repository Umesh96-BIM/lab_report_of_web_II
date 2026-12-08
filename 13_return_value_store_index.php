<!-- Q13: Return the value stored at a given index of an array -->
<?php
function valueAt(array $arr, int $index) {
    if (array_key_exists($index, $arr)) {
        return $arr[$index];
    }
    return "Index $index does not exist";
}

$numbers = [10, 20, 30, 40, 50];

echo "Value at index 2: " . valueAt($numbers, 2) . "<br>";
echo "Value at index 4: " . valueAt($numbers, 4) . "<br>";
echo "Value at index 9: " . valueAt($numbers, 9) . "<br>";
?>
