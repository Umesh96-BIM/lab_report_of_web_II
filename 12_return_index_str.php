<!-- Q12: Return the index of a string in an array, or -1 if it is not found -->
<?php
function findIndex(array $arr, string $value) {
    $index = array_search($value, $arr, true); 
    return $index === false ? -1 : $index;
}

$fruits = ["apple", "banana", "cherry", "mango"];

echo "Index of 'cherry': " . findIndex($fruits, "cherry") . "<br>";
echo "Index of 'grape': "  . findIndex($fruits, "grape") . " (not found)<br>";
?>