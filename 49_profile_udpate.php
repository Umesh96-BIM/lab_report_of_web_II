<!-- Q49: Profile image upload - PNG, JPG/JPEG only, max 500 KB -->
<!DOCTYPE html>
<html><head><title>Q49 - Profile Image Upload</title>
<style> body { font-family: Arial, sans-serif; margin: 20px; } .err { color: red; } .ok { color: green; } img { max-width: 200px; border: 1px solid #888; } </style>
</head>
<body>
<h2>Upload Profile Image</h2>
<p>Allowed: PNG, JPG, JPEG. Maximum size: 500 KB.</p>
<form method="post" enctype="multipart/form-data">
    Upload Image:
    <input type="file" name="image" required>
    <input type="submit" name="submit" value="Upload">
</form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $file = $_FILES['image'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ["png", "jpg", "jpeg"];

    if ($file['size'] > 512000) {
        echo "Image must be below 500 KB.";
    }
    elseif (!in_array($ext, $allowed)) {
        echo "Only PNG and JPG images allowed.";
    }
    elseif (getimagesize($file['tmp_name']) == false) {
        echo "Invalid image file.";
    }
    else {
        if (!is_dir("images"))
            mkdir("images");

        $name = time() . "." . $ext;

        if (move_uploaded_file(
            $file['tmp_name'], "images/" . $name
        ))
            echo "Image uploaded successfully.";
        else
            echo "Upload failed.";
    }
}
?>