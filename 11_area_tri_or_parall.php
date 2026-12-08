<!-- // Q11: Area of a triangle or parallelogram -->

<?php
function shapeArea($base, $height, $shape) {
    $shape = strtolower(trim($shape));
    if ($shape === "triangle") {
        return 0.5 * $base * $height;
    } elseif ($shape === "parallelogram") {
        return $base * $height;
    }
    return "Unknown shape: $shape";
}

echo "Triangle (10, 5): " . shapeArea(10, 5, "triangle") . "<br>";
echo "Parallelogram (10, 5): " . shapeArea(10, 5, "parallelogram") . "<br>";
echo "Circle (10, 5): " . shapeArea(10, 5, "circle") . "<br>";
?>