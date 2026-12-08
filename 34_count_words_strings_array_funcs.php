<!-- 34accept a sentence from the user, convert the sentence into an array of words,
   and use appropriate PHP string and array functions to 
   count the total number of words and determine the frequency of each word. 
   Display each word along with its frequency -->
<!DOCSTYPE html>
<html><head> </head>
<body>
<form method="post">
    Enter sentence:
    <input type="text" name="sentence" required>
    <input type="submit" name="submit" value="Count">
</form>
</body>
</html>
<?php
if (isset($_POST['submit'])) {
    $s = strtolower(trim($_POST['sentence']));
    $words = preg_split('/\s+/', $s);

    $frequency = array_count_values($words);

    echo "Total words: " . count($words) . "<br>";

    foreach ($frequency as $word => $count) {
        echo $word . " = " . $count . "<br>";
    }
}
?>