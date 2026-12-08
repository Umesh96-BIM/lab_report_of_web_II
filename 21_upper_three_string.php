<!-- 
// Q21: Uppercase the last three characters; if fewer than three, uppercase the whole string -->
<?php
function upperLastThree(string $str): string {
    if (strlen($str) < 3) {
        return strtoupper($str);
    }
    return substr($str, 0, -3) . strtoupper(substr($str, -3));
}

echo upperLastThree("Python") . "<br>";   // PytHON
echo upperLastThree("php") . "<br>";      // PHP
echo upperLastThree("ab") . "<br>";       // AB
?>