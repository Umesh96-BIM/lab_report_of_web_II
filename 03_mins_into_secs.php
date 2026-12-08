<!-- 3. Write a PHP function that accepts an integer representing minutes and converts it into 
seconds.  -->

<?php
function minutesToSeconds(int $minutes): int {
    return $minutes * 60;
}

echo "5 minutes = " . minutesToSeconds(5) . " seconds<br>";
echo "30 minutes = " . minutesToSeconds(30) . " seconds<br>";
?>
