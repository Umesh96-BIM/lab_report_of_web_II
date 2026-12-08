<!-- Write a PHP program to create variables using different PHP data types. Display the 
values using echo and print, display array contents using print_r() and var_dump(), and 
demonstrate checking the data types of the variables.  -->
<?php
// 1. Creating variables with different PHP data types
$hello= "Hello, World!";             // String
$num= 42;                          // Integer
$decimal= 3.14;                     // Float
$bool= true;                        // Boolean
$product= ["Apple", "Banana", 100];   // Indexed Array
$nothing= null;                        // NULL
// 2. Displaying values using echo and print
echo "Displaying Values<br>";
echo "String using echo: " . $hello . "<br>";
print "Integer using print: " . $num . "<br>";
echo "Float using echo: " . $decimal. "<br>";
echo "Boolean using echo: " . ($bool? "true" : "false") . "<br><br>";
// 3. Displaying array contents using print_r() and var_dump()
echo "Array Output with print_r()<br>";
print_r($product);
echo "<br>Variable Info with var_dump()<br>";
var_dump($product);
var_dump($nothing);
// 4. Demonstrating how to check data types
echo "<br>Checking Data Types<br>";
echo "Type of \$hello: " . gettype($hello) . "<br>";
echo "Is \$num an integer? " . (is_int($num) ? "Yes" : "No") . "<br>";
echo "Is \$decimal a float? " . (is_float($decimal) ? "Yes" : "No") . "br";
echo "Is \$product an array? " . (is_array($product) ? "Yes" : "No") . "<br>";
?>