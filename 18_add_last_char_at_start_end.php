<!-- 
// Q18: Add the last character of the string to both the beginning and the end -->
<?php
function lastCharBothEnds(string $str): string {
    if ($str === "") {
        return $str;
    }
    $last = substr($str, -1);
    return $last . $str . $last;
}

echo lastCharBothEnds("Hello") . "<br>";   // oHelloo
echo lastCharBothEnds("abc") . "<br>";     // cabcc
?>