<!-- 
// Q31: array_merge, array_intersect, array_diff -->
<?php
function show($title, $arr) {
    echo "<h4>$title</h4>" . (empty($arr) ? "None" : implode(", ", $arr)) . "<br>";
}

$classA = ["Ravi", "Sita", "Hari", "Gita", "Anil", "Maya"];
$classB = ["Maya", "Bikash", "Sita", "Nisha", "Ram", "Anil"];

show("Class A", $classA);
show("Class B", $classB);
show("All students (array_merge)", array_merge($classA, $classB));
show("Merged without duplicates (array_unique)", array_unique(array_merge($classA, $classB)));
show("Common to both classes (array_intersect)", array_intersect($classA, $classB));
show("Only in Class A (array_diff)", array_diff($classA, $classB));
?>
