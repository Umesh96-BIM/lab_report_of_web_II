<!-- Q14: Minimum cars needed. Each car holds 1 driver + 4 passengers = 5 people.
Assumes the number of people includes the drivers. -->

<?php
function carsRequired(int $people): int {
    if ($people <= 0) {
        return 0;
    }
    return (int) ceil($people / 5);
}

foreach ([1, 5, 6, 12, 25] as $n) {
    echo "$n people need " . carsRequired($n) . " car(s)<br>";
}
?>