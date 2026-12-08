<!-- 
// Q9: True if the integer is evenly divisible by 5 -->
<?php
function isDivisibleBy5(int $n): bool {
    return $n % 5 == 0;
}

echo "25: " . var_export(isDivisibleBy5(25), true) . "<br>";
echo "17: " . var_export(isDivisibleBy5(17), true) . "<br>";
?>