<!-- 
// Q20: Largest of three integers (form input) -->
<?php
function largest(int $a, int $b, int $c): int {
    if ($a >= $b && $a >= $c) return $a;
    if ($b >= $a && $b >= $c) return $b;
    return $c;
}

$result = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $a = $_POST["a"] ?? "";
    $b = $_POST["b"] ?? "";
    $c = $_POST["c"] ?? "";
    if (filter_var($a, FILTER_VALIDATE_INT) === false ||
        filter_var($b, FILTER_VALIDATE_INT) === false ||
        filter_var($c, FILTER_VALIDATE_INT) === false) {
        $result = "Please enter three valid integers.";
    } else {
        $result = "Largest number: " . largest((int)$a, (int)$b, (int)$c);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Largest of Three</title></head>
<body>
    <h2>Largest of Three Integers</h2>
    <form method="post">
        First: <input type="text" name="a"><br><br>
        Second: <input type="text" name="b"><br><br>
        Third: <input type="text" name="c"><br><br>
        <input type="submit" value="Find Largest">
    </form>
    <p><?php echo $result; ?></p>
</body>
</html>