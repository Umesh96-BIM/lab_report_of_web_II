<!-- 
// Q30: Marks of 10 students -->
<?php
$marks = [78, 92, 65, 88, 45, 73, 59, 95, 82, 67];

echo "<h3>Marks: " . implode(", ", $marks) . "</h3>";
echo "Number of students: " . count($marks) . "<br>";
echo "Total marks: " . array_sum($marks) . "<br>";
echo "Average marks: " . round(array_sum($marks) / count($marks), 2) . "<br>";
echo "Highest marks: " . max($marks) . "<br>";
echo "Lowest marks: " . min($marks) . "<br>";

$asc = $marks;  sort($asc);
$desc = $marks; rsort($desc);
echo "Ascending order: " . implode(", ", $asc) . "<br>";
echo "Descending order: " . implode(", ", $desc) . "<br>";
?>
 