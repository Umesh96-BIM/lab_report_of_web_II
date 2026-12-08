<!-- 
// Q16: Add "if" to the start of a string unless it already starts with "if" -->
<?php
function addIf(string $str): string {
    if (substr($str, 0, 2) === "if") {
        return $str;
    }else{
    return "if " . $str;
    }
}

echo addIf("else") . "<br>";
echo addIf("if x > 5") . "<br>";
echo addIf("ifelse") . "<br>";
?>