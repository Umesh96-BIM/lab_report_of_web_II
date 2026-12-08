<!-- 
// Q51: Nepal annual income tax calculator, FY 2083/84 (2026/27)
// Single schedule for resident individuals. Edit this array if your lab question differs. -->
<?php
$slabs = [
    ["from" => 0,       "to" => 1000000, "rate" => 1],
    ["from" => 1000000, "to" => 1500000, "rate" => 10],
    ["from" => 1500000, "to" => 2500000, "rate" => 20],
    ["from" => 2500000, "to" => 4000000, "rate" => 27],
    ["from" => 4000000, "to" => null,    "rate" => 29],
];

$submitted = isset($_POST['submit']);
$income = $submitted ? trim($_POST['income'] ?? '') : '';
$valid = $submitted && is_numeric($income) && $income >= 0;
if ($valid) {
    $income = (float)$income;
}

$rows = [];
$total = 0;
if ($valid) {
    foreach ($slabs as $s) {
        if ($income <= $s["from"]) {
            break;
        }
        $upper = $s["to"] ?? INF;
        $amount = min($income, $upper) - $s["from"];
        $tax = $amount * $s["rate"] / 100;
        $total += $tax;
        $rows[] = [$amount, $s["rate"], $tax];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Nepal Income Tax FY 2083/84</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  table { border-collapse: collapse; margin-top: 10px; }
  th, td { border: 1px solid #888; padding: 6px 12px; text-align: right; }
  th { background: #eee; }
  td:first-child, th:first-child { text-align: left; }
</style>
</head>
<body>
<h2>Nepal Income Tax Calculator (FY 2083/84)</h2>

<h4>Tax Slabs Used</h4>
<table>
  <tr><th>Slab (Rs.)</th><th>Rate</th></tr>
  <?php foreach ($slabs as $s): ?>
  <tr>
    <td><?= $s["to"] === null
        ? "Above " . number_format($s["from"])
        : number_format($s["from"]) . " - " . number_format($s["to"]) ?></td>
    <td><?= $s["rate"] ?>%</td>
  </tr>
  <?php endforeach; ?>
</table>
<br>

<form method="post">
  Annual Taxable Income:
  <input type="number" name="income" min="0" step="any" required
         value="<?= htmlspecialchars($_POST['income'] ?? '') ?>">
  <input type="submit" name="submit" value="Calculate Tax">
</form>

<?php if ($submitted && !$valid): ?>
  <p style="color:red">Invalid income.</p>
<?php elseif ($valid): ?>
  <h3>Tax Calculation</h3>
  <p>Income: Rs. <?= number_format($income, 2) ?></p>
  <table>
    <tr><th>Income in slab</th><th>Rate</th><th>Tax</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr>
      <td>Rs. <?= number_format($r[0], 2) ?></td>
      <td><?= $r[1] ?>%</td>
      <td>Rs. <?= number_format($r[2], 2) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <p><b>Total Tax: Rs. <?= number_format($total, 2) ?></b><br>
     Net Income: Rs. <?= number_format($income - $total, 2) ?></p>
<?php endif; ?>
</body>
</html>