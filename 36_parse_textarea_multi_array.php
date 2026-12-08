<!-- // Q36: Sentence processing + student data processing via HTML form -->

<?php
function h($v) { return htmlspecialchars($v); }
$posted = $_SERVER["REQUEST_METHOD"] === "POST";
$defaultStudents = "101,ravi sharma,BCA,78\n102,sita thapa,BSc,92\n103,hari prasad,BBA,65\n104,gita karki,BCA,88";

$sentence = $_POST['sentence'] ?? '';
$find     = $_POST['find'] ?? '';
$old      = $_POST['old'] ?? '';
$new      = $_POST['new'] ?? '';
$data     = $_POST['students'] ?? $defaultStudents;
$searchQ  = $_POST['search'] ?? '';
$addRoll  = trim($_POST['add_roll'] ?? '');
$addName  = trim($_POST['add_name'] ?? '');
$addCourse= trim($_POST['add_course'] ?? '');
$addMarks = trim($_POST['add_marks'] ?? '');
$removeRoll = trim($_POST['remove_roll'] ?? '');

function renderTable($title, $rows) {
    echo "<h4>" . h($title) . "</h4>";
    if (empty($rows)) { echo "<p>No records.</p>"; return; }
    echo "<table border='1' cellpadding='6' cellspacing='0'>
          <tr><th>Roll No</th><th>Name</th><th>Course</th><th>Marks</th></tr>";
    foreach ($rows as $r) {
        echo "<tr><td>" . h($r['roll']) . "</td><td>" . h($r['name']) . "</td><td>" . h($r['course']) . "</td><td>{$r['marks']}</td></tr>";
    }
    echo "</table>";
}
?>
<!DOCTYPE html>
<html><head><title>Q36 - Sentence & Student Processing</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  fieldset { margin-bottom: 15px; }
  td, th { text-align: left; }
  .box { background: #f4f4f4; padding: 10px; margin-bottom: 15px; }
</style></head>
<body>
<h2>Sentence and Student Data Processing</h2>

<form method="post">
  <fieldset>
    <legend>Sentence</legend>
    Sentence: <input type="text" name="sentence" size="60" value="<?= h($sentence) ?>"><br><br>
    Word to search: <input type="text" name="find" value="<?= h($find) ?>"><br><br>
    Replace <input type="text" name="old" value="<?= h($old) ?>">
    with <input type="text" name="new" value="<?= h($new) ?>">
  </fieldset>

  <fieldset>
    <legend>Student Data</legend>
    Students (one per line: roll,name,course,marks):<br>
    <textarea name="students" rows="6" cols="50"><?= h($data) ?></textarea><br><br>
    Search (roll or name): <input type="text" name="search" value="<?= h($searchQ) ?>"><br><br>
    Add student:
    Roll <input type="text" name="add_roll" size="5" value="<?= h($addRoll) ?>">
    Name <input type="text" name="add_name" value="<?= h($addName) ?>">
    Course <input type="text" name="add_course" size="8" value="<?= h($addCourse) ?>">
    Marks <input type="number" name="add_marks" style="width:70px" value="<?= h($addMarks) ?>"><br><br>
    Remove student by roll: <input type="text" name="remove_roll" size="6" value="<?= h($removeRoll) ?>">
  </fieldset>
  <input type="submit" value="Process">
</form>

<?php if ($posted): ?>
<hr>
<?php if (trim($sentence) !== ''): ?>
<h3>Sentence Results</h3>
<div class="box">
<?php
$pos = ($find !== '') ? stripos($sentence, $find) : false;
echo "Original: " . h($sentence) . "<br>";
echo "Number of characters: " . strlen($sentence) . "<br>";
echo "Number of words: " . str_word_count($sentence) . "<br>";
echo "Uppercase: " . h(strtoupper($sentence)) . "<br>";
echo "Lowercase: " . h(strtolower($sentence)) . "<br>";
echo "Title case: " . h(ucwords(strtolower($sentence))) . "<br>";
echo "Reversed: " . h(strrev($sentence)) . "<br>";
echo "Position of '" . h($find) . "': " . ($find === '' ? "No word given" : ($pos === false ? "Not found" : $pos . " (0-based)")) . "<br>";
echo "After replacement: " . h($old !== '' ? str_ireplace($old, $new, $sentence) : $sentence) . "<br>";
?>
</div>
<?php endif; ?>

<h3>Student Results</h3>
<?php
$students = [];
foreach (explode("\n", $data) as $line) {
    $p = array_map('trim', explode(',', $line));
    if (count($p) === 4 && $p[0] !== '' && is_numeric($p[3])) {
        $students[] = [
            "roll"   => $p[0],
            "name"   => ucwords(strtolower(preg_replace('/\s+/', ' ', $p[1]))),
            "course" => strtoupper($p[2]),
            "marks"  => (float)$p[3],
        ];
    }
}
renderTable("Original Records", $students);

// Adding
if ($addRoll !== '' && $addName !== '' && is_numeric($addMarks)) {
    $students[] = [
        "roll"   => $addRoll,
        "name"   => ucwords(strtolower($addName)),
        "course" => strtoupper($addCourse),
        "marks"  => (float)$addMarks,
    ];
    echo "<p>Added student with roll " . h($addRoll) . " (array_push).</p>";
    renderTable("After Adding", $students);
}

// Removing
if ($removeRoll !== '') {
    $before = count($students);
    $students = array_values(array_filter($students, fn($s) => $s['roll'] !== $removeRoll));
    echo "<p>" . ($before - count($students)) . " record(s) removed for roll " . h($removeRoll) . ".</p>";
    renderTable("After Removing", $students);
}

// Searching
if (trim($searchQ) !== '') {
    $q = trim($searchQ);
    $found = array_values(array_filter($students, fn($s) => $s['roll'] === $q || stripos($s['name'], $q) !== false));
    renderTable("Search Results for '" . $q . "'", $found);
}

// Sorting by marks
$desc = $students;
usort($desc, fn($a, $b) => $b['marks'] <=> $a['marks']);
renderTable("Sorted by Marks (Descending)", $desc);
renderTable("Sorted by Marks (Ascending)", array_reverse($desc));

// Count, total, average
echo "<h4>Statistics</h4><div class='box'>";
if (count($students) > 0) {
    $marks = array_column($students, 'marks');
    echo "Number of students: " . count($students) . "<br>";
    echo "Total marks: " . array_sum($marks) . "<br>";
    echo "Average marks: " . round(array_sum($marks) / count($marks), 2) . "<br>";
    echo "Highest marks: " . max($marks) . "<br>";
    echo "Lowest marks: " . min($marks) . "<br>";
} else {
    echo "No student data available.";
}
echo "</div>";
?>
<?php endif; ?>
</body></html>