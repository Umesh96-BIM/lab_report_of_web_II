<!-- 2. Write a PHP program to calculate the area of a circle by accepting the radius as input 
 and defining the value of PI as a constant.  -->
<?php
define("PI_VALUE", 3.14159);

$result = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $radius = $_POST["radius"];
    if (!is_numeric($radius) || $radius < 0) {
        $result = "Please enter a valid non-negative radius.";
    } else {
        $area = PI_VALUE * $radius * $radius;
        $result = "Area of circle with radius $radius = " . round($area, 2);
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Circle Area</title></head>
<body>
    <h2>Area of a Circle</h2>
    <form method="post">
        Radius: <input type="text" name="radius">
        <input type="submit" value="Calculate">
    </form>
    <p><?php echo $result; ?></p>
</body>
</html>