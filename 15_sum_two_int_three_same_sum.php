<!-- 
// Q15: Sum of two integers; if equal, return three times their sum -->
<?php
function sum(int $a, int $b): int {
    $sum = $a + $b;
    return ($a === $b) ? $sum * 3 : $sum;
}

echo "sum(1, 2) = " . sum(1, 2) . "<br>";
echo "sum(3, 2) = " . sum(3, 2) . "<br>";
echo "sum(2, 2) = " . sum(2, 2) . "<br>";
?>