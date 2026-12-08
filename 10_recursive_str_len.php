<!-- 
// Q10: Recursive string length -->
<?php
function recursiveLength(string $str): int {
    if ($str === "") {          // base case: empty string has length 0
        return 0;
    }
    return 1 + recursiveLength(substr($str, 1));  // count 1st char + length of the rest
}

echo 'Length of "Hello" = ' . recursiveLength("Hello") . "<br>";
echo 'Length of "" = ' . recursiveLength("") . "<br>";
?>