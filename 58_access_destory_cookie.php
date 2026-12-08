<?php
// Create cookie
if (isset($_POST['create'])) {
    setcookie("user", "Umesh", time() + 3600, "/");
    echo "Cookie created. Refresh the page to access it.";
}

// Access cookie
if (isset($_POST['access'])) {
    if (isset($_COOKIE['user'])) {
        echo "Cookie value: " . $_COOKIE['user'];
    } else {
        echo "Cookie does not exist.";
    }
}

// Destroy cookie
if (isset($_POST['destroy'])) {
    setcookie("user", "", time() - 3600, "/");
    echo "Cookie destroyed.";
}
?>
<!DOCTYPE html>
<html><head><title>Cookies</title></head>
<body>
<form method="post">
    <button name="create">Create Cookie</button>
    <button name="access">Access Cookie</button>
    <button name="destroy">Destroy Cookie</button>
</form>
</body>
</html>
