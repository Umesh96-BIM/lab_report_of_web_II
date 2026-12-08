<!-- 
// Q22: Simple interest = (P * R * T) / 100 -->
<?php
function simpleInterest(float $p, float $r, float $t): float {
    return ($p * $r * $t) / 100;
}

$principal = $rate = $time = "";
$error = $output = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $principal = trim($_POST["principal"] ?? "");
    $rate = trim($_POST["rate"] ?? "");
    $time = trim($_POST["time"] ?? "");

    if (!is_numeric($principal) || !is_numeric($rate) || !is_numeric($time)) {
        $error = "Please enter numeric values in all fields.";
    } elseif ($principal < 0 || $rate < 0 || $time < 0) {
        $error = "Values cannot be negative.";
    } else {
        $si    = simpleInterest($principal, $rate, $time);
        $total = $principal + $si;
        $output = "Simple Interest: " . number_format($si, 2) .
                  "<br>Total Amount: " . number_format($total, 2);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Simple Interest</title></head>
<body>
    <h2>Simple Interest Calculator</h2>
    <form method="post">
        Principal: <input type="text" name="principal" value="<?php echo htmlspecialchars($principal); ?>"><br><br>
        Rate : <input type="text" name="rate" value="<?php echo htmlspecialchars($rate); ?>"><br><br>
        Time (per years): <input type="text" name="time" value="<?php echo htmlspecialchars($time); ?>"><br><br>
        <input type="submit" value="Calculate">
    </form>
    <?php
    if ($error !== "") echo "<p style='color:red;'>$error</p>";
    if ($output !== "") echo "<p>$output</p>";
    ?>
</body>
</html>