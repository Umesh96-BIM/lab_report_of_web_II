<!-- 
// Q19: Add the first three characters to both ends; if fewer than three, use all available characters -->
<?php
function newChar(string $str): string {
    $front = substr($str, 0, 3);   // substr already returns what is available if the string is short
    return $front . $str . $front;
}

echo newChar("Python") . "<br>";   // PytPythonPyt
echo newChar("Hi") . "<br>";       // HiHiHi
?>