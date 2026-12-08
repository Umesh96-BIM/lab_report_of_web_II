<?php
// Q25: Array functions for searching, sorting, counting and processing

function show(string $label, $value): void {
    echo "<b>$label</b><pre>";
    print_r($value);
    echo "</pre>";
}

$nums  = [42, 7, 19, 7, 88, 3, 19, 7];
$fruit = ["banana", "apple", "cherry", "mango"];
$marks = ["Ram" => 78, "Sita" => 92, "Hari" => 65];

echo "<h3>Counting</h3>";
echo "count(\$nums) = " . count($nums) . "<br>";
echo "array_sum(\$nums) = " . array_sum($nums) . "<br>";
echo "max / min = " . max($nums) . " / " . min($nums) . "<br>";
show("array_count_values(\$nums)", array_count_values($nums));
show("array_unique(\$nums)", array_unique($nums));

echo "<h3>Searching</h3>";
echo "in_array('apple', \$fruit): " . var_export(in_array("apple", $fruit), true) . "<br>";
echo "array_search('cherry', \$fruit): " . array_search("cherry", $fruit) . "<br>";
echo "array_key_exists('Sita', \$marks): " . var_export(array_key_exists("Sita", $marks), true) . "<br>";
show("array_keys(\$nums, 7) (positions of 7)", array_keys($nums, 7));

echo "<h3>Sorting</h3>";
$a = $nums; sort($a);            show("sort() ascending", $a);
$a = $nums; rsort($a);           show("rsort() descending", $a);
$a = $fruit; sort($a);           show("sort() strings", $a);
$a = $marks; asort($a);          show("asort() by value, keys kept", $a);
$a = $marks; arsort($a);         show("arsort() by value descending", $a);
$a = $marks; ksort($a);          show("ksort() by key", $a);
$a = $fruit; usort($a, fn($x, $y) => strlen($x) <=> strlen($y));
show("usort() by string length", $a);

echo "<h3>Processing</h3>";
show("array_map() squares", array_map(fn($n) => $n * $n, [1, 2, 3, 4]));
show("array_filter() even numbers", array_values(array_filter($nums, fn($n) => $n % 2 === 0)));
echo "array_reduce() product of [1,2,3,4]: " . array_reduce([1, 2, 3, 4], fn($c, $n) => $c * $n, 1) . "<br>";
show("array_slice(\$nums, 1, 3)", array_slice($nums, 1, 3));
show("array_merge()", array_merge([1, 2], [3, 4]));
show("array_reverse(\$fruit)", array_reverse($fruit));
show("array_combine(\$fruit, [1,2,3,4])", array_combine($fruit, [1, 2, 3, 4]));
echo "implode(', ', \$fruit): " . implode(", ", $fruit) . "<br>";
show("explode(',', 'a,b,c')", explode(",", "a,b,c"));

$stack = [1, 2, 3];
array_push($stack, 4);   // add to end
array_unshift($stack, 0); // add to start
$last  = array_pop($stack);
$first = array_shift($stack);
echo "After push/unshift then pop ($last) and shift ($first): " . implode(", ", $stack) . "<br>";
?>