<!-- // Q6: Approximate age in days (365 days per year; 365.25 would also account for leap years) -->
<?php
function ageInDays($years) {
    return $years * 365;
}

echo "Age 20 is approximately " . ageInDays(20) . " days<br>";
echo "Age 35 is approximately " . ageInDays(35) . " days<br>";
?>