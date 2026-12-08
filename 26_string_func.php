<!-- 
// Q26: String functions on a sentence -->
<?php
function h($v) { return htmlspecialchars($v); }
$posted = $_SERVER["REQUEST_METHOD"] === "POST";
$s = $_POST['sentence'] ?? '';
$find = $_POST['find'] ?? '';
$old = $_POST['old'] ?? '';
$new = $_POST['new'] ?? '';
?>
<!DOCTYPE html>
<html><head><title>String Functions</title></head>
<body>
<h2>String Functions on a Sentence</h2>
<form method="post">
  Sentence: <input type="text" name="sentence" size="50" value="<?= h($s) ?>" required><br><br>
  Word to find: <input type="text" name="find" value="<?= h($find) ?>"><br><br>
  Replace word: <input type="text" name="old" value="<?= h($old) ?>">
  with <input type="text" name="new" value="<?= h($new) ?>"><br><br>
  <input type="submit" value="Process">
</form>
<?php if ($posted): ?>
<h3>Results</h3>
<?php
$pos = ($find !== '') ? stripos($s, $find) : false;
echo "Number of characters: " . strlen($s) . "<br>";
echo "Number of words: " . str_word_count($s) . "<br>";
echo "Uppercase: " . h(strtoupper($s)) . "<br>";
echo "Lowercase: " . h(strtolower($s)) . "<br>";
echo "Reversed: " . h(strrev($s)) . "<br>";
echo "Trimmed: '" . h(trim($s)) . "'<br>";
echo "Position of '" . h($find) . "': " . ($pos === false ? "Not found" : $pos . " (0-based)") . "<br>";
echo "After replacing '" . h($old) . "' with '" . h($new) . "': "
     . h($old !== '' ? str_ireplace($old, $new, $s) : $s) . "<br>";
?>
<?php endif; ?>
</body></html>
