<?php
// Q27: Compare strings, search/extract substring, split email
function h($v) { return htmlspecialchars($v); }
$posted = $_SERVER["REQUEST_METHOD"] === "POST";
$s1 = $_POST['s1'] ?? '';
$s2 = $_POST['s2'] ?? '';
$email = $_POST['email'] ?? '';
$search = $_POST['search'] ?? '';
$start = (int)($_POST['start'] ?? 0);
$len = (int)($_POST['len'] ?? 3);
?>
<!DOCTYPE html>
<html>
<head><title>Strings &amp; Email</title></head>
<body>
<h2>Two Strings and an Email</h2>
<form method="post">
  String 1: <input type="text" name="s1" value="<?= h($s1) ?>" required><br><br>
  String 2: <input type="text" name="s2" value="<?= h($s2) ?>" required><br><br>
  Substring to search in String 1: <input type="text" name="search" value="<?= h($search) ?>"><br><br>
  Extract from String 1 - start: <input type="number" name="start" value="<?= $start ?>" style="width:60px">
  length: <input type="number" name="len" value="<?= $len ?>" style="width:60px"><br><br>
  Email: <input type="text" name="email" value="<?= h($email) ?>" required><br><br>
  <input type="submit" value="Submit">
</form>

<?php if ($posted): ?>
<h3>Results</h3>
<?php
// 1. Compare strings
$cmp = strcmp($s1, $s2);
echo "strcmp (case-sensitive): " .
    ($cmp == 0 ? "Strings are equal" : ($cmp < 0 ? "String 1 is less than String 2" : "String 1 is greater than String 2")) . "<br>";
echo "strcasecmp (case-insensitive): " . (strcasecmp($s1, $s2) == 0 ? "Equal" : "Not equal") . "<br>";

// 2. Search and extract substring
$p = ($search !== '') ? strpos($s1, $search) : false;
echo "Search '" . h($search) . "' in String 1: " . ($p === false ? "Not found" : "Found at position $p") . "<br>";
echo "Extracted substring (substr): '" . h(substr($s1, $start, $len)) . "'<br>";

// 3. Split email into username and domain
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $parts = explode('@', $email);
    echo "Username: " . h($parts[0]) . "<br>";
    echo "Domain: " . h($parts[1]) . "<br>";
    // Alternative using strstr / strrchr
    echo "Username (strstr): " . h(strstr($email, '@', true)) . "<br>";
    echo "Domain (strrchr): " . h(substr(strrchr($email, '@'), 1)) . "<br>";
} else {
    echo "Invalid email address.<br>";
}
?>
<?php endif; ?>
</body>
</html>