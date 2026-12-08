<!-- 
// Q28: Clean name/email/sentence, word count, palindrome check -->
<?php
function h($v) { return htmlspecialchars($v); }
$posted = $_SERVER["REQUEST_METHOD"] === "POST";
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$sentence = $_POST['sentence'] ?? '';
?>
<!DOCTYPE html>
<html><head><title> Name, Email, Sentence</title></head>
<body>
<h2>Name, Email and Sentence Processing</h2>
<form method="post">
  Name: <input type="text" name="name" value="<?= h($name) ?>" required><br><br>
  Email: <input type="text" name="email" value="<?= h($email) ?>" required><br><br>
  Sentence: <input type="text" name="sentence" size="50" value="<?= h($sentence) ?>" required><br><br>
  <input type="submit" value="Process">
</form>
<?php if ($posted): ?>
<?php
// Remove leading/trailing and extra internal whitespace
$cleanName = preg_replace('/\s+/', ' ', trim($name));
$cleanEmail = strtolower(trim($email));
$cleanSentence = preg_replace('/\s+/', ' ', trim($sentence));

$properName = ucwords(strtolower($cleanName));
$words = str_word_count($cleanSentence);

// Palindrome: ignore case, spaces and punctuation
$normalized = strtolower(preg_replace('/[^a-z0-9]/i', '', $cleanSentence));
$isPal = ($normalized !== '' && $normalized === strrev($normalized));
?>
<h3>Original Values</h3>
Name: '<?= h($name) ?>'<br>
Email: '<?= h($email) ?>'<br>
Sentence: '<?= h($sentence) ?>'<br>

<h3>Processed Values</h3>
Name (proper case): <?= h($properName) ?><br>
Email (lowercase): <?= h($cleanEmail) ?><br>
Sentence (whitespace cleaned): <?= h($cleanSentence) ?><br>
Word count: <?= $words ?><br>
Palindrome: <?= $isPal ? "Yes, the sentence is a palindrome" : "No, the sentence is not a palindrome" ?><br>
<?php endif; ?>
</body></html>
