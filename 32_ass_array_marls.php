<!-- 
// Q32: Associative array of names => marks -->
<?php
function show($title, $arr) {
    echo "<h4>$title</h4><table border='1' cellpadding='4'><tr><th>Name</th><th>Marks</th></tr>";
    foreach ($arr as $k => $v) echo "<tr><td>$k</td><td>$v</td></tr>";
    echo "</table>";
}

$records = ["Ravi" => 78, "Sita" => 92, "Hari" => 65, "Gita" => 88, "Anil" => 45, "Maya" => 73];

show("Original records", $records);
echo "<b>Keys:</b> " . implode(", ", array_keys($records)) . "<br>";
echo "<b>Values:</b> " . implode(", ", array_values($records)) . "<br>";

$search = "Gita";
if (array_key_exists($search, $records))
    echo "<b>Search '$search':</b> Found, marks = {$records[$search]}<br>";
else
    echo "<b>Search '$search':</b> Not found<br>";

$a = $records; ksort($a);  show("Sorted by name, ascending (ksort)", $a);
$a = $records; krsort($a); show("Sorted by name, descending (krsort)", $a);
$a = $records; asort($a);  show("Sorted by marks, ascending (asort)", $a);
$a = $records; arsort($a); show("Sorted by marks, descending (arsort)", $a);
?>
