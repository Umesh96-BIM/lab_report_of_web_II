<!-- 
// Q17: Repeat the first two characters four times; if shorter than 2 characters, return the original -->
<?php
function repeatFirstTwo(string $str): string {
    if (strlen($str) < 2) {
        return $str;
    }
    return str_repeat(substr($str, 0, 2), 4);
}
echo repeatFirstTwo("Hello") . "<br>";   // HeHeHeHe
echo repeatFirstTwo("PHP") . "<br>";     // PHPHPHPH
echo repeatFirstTwo("a") . "<br>";       // a
?>