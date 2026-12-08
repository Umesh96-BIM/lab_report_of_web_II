<!-- // Q7: Football team points calculator (3 for a win, 1 for a draw, 0 for a loss) -->
<?php
function calculatePoints(int $wins, int $draws, int $losses): int {
    return ($wins * 3) + ($draws * 1) + ($losses * 0);
}

$wins = $draws = $losses = "";
$error = "";
$output = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $wins   = trim($_POST["wins"] ?? "");
    $draws  = trim($_POST["draws"] ?? "");
    $losses = trim($_POST["losses"] ?? "");

    // Validation: all must be whole numbers and not negative
    foreach (["Wins" => $wins, "Draws" => $draws, "Losses" => $losses] as $label => $val) {
        if ($val === "" || filter_var($val, FILTER_VALIDATE_INT) === false) {
            $error = "$label must be a whole number.";
            break;
        }
        if ((int)$val < 0) {
            $error = "$label cannot be negative.";
            break;
        }
    }

    if ($error === "") {
        $w = (int)$wins; $d = (int)$draws; $l = (int)$losses;
        $played = $w + $d + $l;
        $points = calculatePoints($w, $d, $l);
        $output = "Total games played: $played<br>Total points: $points";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Football Points</title></head>
<body>
    <h2>Football Team Points</h2>
    <form method="post">
        Wins: <input type="text" name="wins" value="<?php echo htmlspecialchars($wins); ?>"><br><br>
        Draws: <input type="text" name="draws" value="<?php echo htmlspecialchars($draws); ?>"><br><br>
        Losses: <input type="text" name="losses" value="<?php echo htmlspecialchars($losses); ?>"><br><br>
        <input type="submit" value="Calculate">
    </form>
    <?php
    if ($error !== "") echo "<p style='color:red;'>$error</p>";
    if ($output !== "") echo "<p>$output</p>";
    ?>
</body>
</html>