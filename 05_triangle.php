<!-- 5.  Write a PHP function that accepts the base and height of a triangle and returns its area.  -->

<?php
function triangleArea($base, $height) {
    return 0.5 * $base * $height;
}

echo "Base 10, height 5: area = " . triangleArea(10, 5) . "<br>";
echo "Area of triangle where base=7.5 and height=5 : " . triangleArea(7.5, 4) . "<br>";
?>