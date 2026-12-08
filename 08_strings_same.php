<!-- // Q8: True if both strings have the same number of characters -->

<?php
function sameLength(string $a, string $b): bool {
    return strlen($a) === strlen($b);
}

echo '"hello" & "world": ' . var_export(sameLength("hello", "world"), true) . "<br>";
echo '"php" & "python": '  . var_export(sameLength("php", "python"), true) . "<br>";
?>