<!-- 
// Q29: Array of 10 student names with common array functions -->
<?php
function show($title, $arr) {
    echo "<h4>$title</h4><pre>" . htmlspecialchars(print_r($arr, true)) . "</pre>";
}
$students = ["Ravi", "Sita", "Hari", "Gita", "Anil", "Maya", "Bikash", "Sita", "Nisha", "Ram"];
show("Original array", $students);
echo "<b>Number of elements:</b> " . count($students) . "<br>";
$search = "Maya";
$key = array_search($search, $students);
echo "<b>Search '$search':</b> " . ($key !== false ? "Found at index $key" : "Not found") . "<br>";
echo "<b>in_array('Zara'):</b> " . (in_array("Zara", $students) ? "Yes" : "No") . "<br>";
$asc = $students;  sort($asc);   show("Sorted ascending (sort)", $asc);
$desc = $students; rsort($desc); show("Sorted descending (rsort)", $desc);
show("Reversed (array_reverse)", array_reverse($students));
array_push($students, "Kiran", "Puja");      // add at end
array_unshift($students, "Aarav");           // add at beginning
show("After array_push() and array_unshift()", $students);
array_pop($students);                        // remove last
array_shift($students);                      // remove first
show("After array_pop() and array_shift()", $students);
$unique = array_unique($students);
show("After array_unique() (duplicate 'Sita' removed)", $unique);
show("Re-indexed with array_values()", array_values($unique));
?>
