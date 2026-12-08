<!-- 
// Q35: Multidimensional array of student records -->
<?php
function h($v) { return htmlspecialchars($v); }

// Raw data with messy names to demonstrate formatting
$students = [
    ["roll" => 101, "name" => "  rAVi   sHARMA ", "course" => "BCA",   "marks" => 78],
    ["roll" => 102, "name" => "SITA thapa",       "course" => "BSc",   "marks" => 92],
    ["roll" => 103, "name" => "hari  prasad",     "course" => "BBA",   "marks" => 65],
    ["roll" => 104, "name" => "gita KARKI",       "course" => "BCA",   "marks" => 88],
    ["roll" => 105, "name" => "anil  Shrestha",   "course" => "BSc",   "marks" => 54],
];

// Format names: trim, collapse extra spaces, proper case
foreach ($students as &$s) {
    $s["name"] = ucwords(strtolower(preg_replace('/\s+/', ' ', trim($s["name"]))));
}
unset($s);

function renderTable($title, $rows) {
    echo "<h3>" . h($title) . "</h3>";
    if (empty($rows)) { echo "<p>No records found.</p>"; return; }
    echo "<table border='1' cellpadding='6' cellspacing='0'>
          <tr><th>Roll No</th><th>Name</th><th>Course</th><th>Marks</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>{$r['roll']}</td><td>" . h($r['name']) . "</td><td>" . h($r['course']) . "</td><td>{$r['marks']}</td></tr>";
    }
    echo "</table>";
}

$query = trim($_POST['query'] ?? '');
?>
<!DOCTYPE html>
<html><head><title>Q35 - Student Records</title></head>
<body>
<h2>Student Records (Multidimensional Array)</h2>

<form method="post">
  Search by roll number or name:
  <input type="text" name="query" value="<?= h($query) ?>">
  <input type="submit" value="Search">
</form>

<?php
renderTable("Complete Records", $students);

// Search by roll number (exact) or name (partial, case-insensitive)
if ($query !== '') {
    $found = array_filter($students, function ($s) use ($query) {
        return (string)$s['roll'] === $query || stripos($s['name'], $query) !== false;
    });
    renderTable("Search Results for '" . $query . "'", array_values($found));
}

// Sort by marks (highest first) without changing the original array
$sorted = $students;
usort($sorted, fn($a, $b) => $b['marks'] <=> $a['marks']);
renderTable("Records Sorted by Marks (Descending)", $sorted);

$sortedAsc = array_reverse($sorted);
renderTable("Records Sorted by Marks (Ascending)", $sortedAsc);

// Average marks
$marks = array_column($students, 'marks');
echo "<h3>Statistics</h3>";
echo "Number of students: " . count($students) . "<br>";
echo "Total marks: " . array_sum($marks) . "<br>";
echo "Average marks: " . round(array_sum($marks) / count($marks), 2) . "<br>";
echo "Highest marks: " . max($marks) . "<br>";
echo "Lowest marks: " . min($marks) . "<br>";
?>
</body></html>