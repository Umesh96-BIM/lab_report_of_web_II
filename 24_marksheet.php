<?php
// Q24: Mark sheet from a multidimensional array
$students = [
    [
        'name'  => 'Ram Bahadur',
        'roll'  => 1,
        'marks' => ['English' => 78, 'Nepali' => 85, 'Math' => 92, 'Science' => 88, 'Computer' => 95]
    ],
    [
        'name'  => 'Sita Sharma',
        'roll'  => 2,
        'marks' => ['English' => 65, 'Nepali' => 72, 'Math' => 58, 'Science' => 70, 'Computer' => 81]
    ],
    [
        'name'  => 'Hari Thapa',
        'roll'  => 3,
        'marks' => ['English' => 40, 'Nepali' => 35, 'Math' => 28, 'Science' => 45, 'Computer' => 50]
    ],
];

$passMark = 40;

function gradeFor(float $pct): string {
    if ($pct >= 90) return "A+";
    else if ($pct >= 80) return "A";
    else if ($pct >= 70) return "B+";
    else if ($pct >= 60) return "B";
    else if ($pct >= 50) return "C";
    else if($pct >= 40) return "D";
    else return "F";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Sheet</title>
    <style>
        table { border-collapse: collapse; margin-bottom: 24px; }
        th, td { border: 1px solid #333; padding: 6px 14px; text-align: center; }
        th { background: #eee; }
        .fail { color: red; }
    </style>
</head>
<body>
<h2>Student Mark Sheet</h2>

<?php foreach ($students as $s):
    $total   = array_sum($s['marks']);
    $count   = count($s['marks']);
    $maxMark = $count * 100;
    $percent = ($total / $maxMark) * 100;
    $failed  = array_filter($s['marks'], fn($m) => $m < $passMark);
    $result  = empty($failed) ? "Pass" : "Fail";
?>
    <h3>Name: <?php echo htmlspecialchars($s['name']); ?> (Roll No: <?php echo $s['roll']; ?>)</h3>
    <table>
        <tr><th>Subject</th><th>Full Marks</th><th>Marks Obtained</th><th>Status</th></tr>
        <?php foreach ($s['marks'] as $subject => $mark): ?>
        <tr>
            <td><?php echo $subject; ?></td>
            <td>100</td>
            <td><?php echo $mark; ?></td>
            <td class="<?php echo $mark < $passMark ? 'fail' : ''; ?>"><?php echo $mark < $passMark ? 'Fail' : 'Pass'; ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><th>Total</th><th><?php echo $maxMark; ?></th><th><?php echo $total; ?></th><th></th></tr>
        <tr><th colspan="2">Percentage</th><td colspan="2"><?php echo number_format($percent, 2); ?>%</td></tr>
        <tr><th colspan="2">Grade</th><td colspan="2"><?php echo $result === "Pass" ? gradeFor($percent) : "F"; ?></td></tr>
        <tr><th colspan="2">Result</th><td colspan="2" class="<?php echo $result === 'Fail' ? 'fail' : ''; ?>"><?php echo $result; ?></td></tr>
    </table>
<?php endforeach; ?>
</body>
</html>