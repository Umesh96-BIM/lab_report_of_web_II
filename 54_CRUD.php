<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // throw exceptions (default in PHP 8.1+)
$conn = mysqli_connect("localhost", "root", "", "college");
mysqli_set_charset($conn, "utf8mb4");

$msg = "";

function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // ---- Add record ----
        if (isset($_POST['add'])) {
            if (($_POST['table'] ?? '') === "courses") {
                $stmt = $conn->prepare("INSERT INTO courses (title, duration, status) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $_POST['title'], $_POST['duration'], $_POST['status']);
            } else {
                $stmt = $conn->prepare(
                    "INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("siisssss",
                    $_POST['name'], $_POST['course_id'], $_POST['fee'], $_POST['rollno'],
                    $_POST['phone'], $_POST['address'], $_POST['dob'], $_POST['status']);
            }
            $stmt->execute();
            $msg = "Record added successfully.";
        }

        // ---- Update course ----
        if (isset($_POST['update_course'])) {
            $stmt = $conn->prepare("UPDATE courses SET title=?, duration=? WHERE id=?");
            $stmt->bind_param("ssi", $_POST['title'], $_POST['duration'], $_POST['id']);
            $stmt->execute();
            $msg = "Course updated.";
        }

        // ---- Update student ----
        if (isset($_POST['update_student'])) {
            $stmt = $conn->prepare("UPDATE students SET name=?, fee=? WHERE id=?");
            $stmt->bind_param("sii", $_POST['name'], $_POST['fee'], $_POST['id']);
            $stmt->execute();
            $msg = "Student updated.";
        }

        // ---- Delete course ----
        if (isset($_POST['delete_course'])) {
            $stmt = $conn->prepare("DELETE FROM courses WHERE id=?");
            $stmt->bind_param("i", $_POST['delete_course']);
            try {
                $stmt->execute();
                $msg = "Course deleted.";
            } catch (mysqli_sql_exception $e) {
                $msg = "Cannot delete course with existing students.";
            }
        }

        // ---- Delete student ----
        if (isset($_POST['delete_student'])) {
            $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
            $stmt->bind_param("i", $_POST['delete_student']);
            $stmt->execute();
            $msg = "Student deleted.";
        }
    } catch (mysqli_sql_exception $e) {
        $msg = "Database error: " . $e->getMessage(); // don't show this in production
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>CRUD</title></head>
<body>
<?php if ($msg): ?><p><strong><?= h($msg) ?></strong></p><?php endif; ?>

<h3>Add Record</h3>
<form method="post">
    Select Table:
    <select name="table">
        <option value="courses">Courses</option>
        <option value="students">Students</option>
    </select><br>

    <b>Course fields</b><br>
    Course Title: <input name="title"><br>
    Duration: <input name="duration"><br>

    <b>Student fields</b><br>
    Name: <input name="name" placeholder="Student name"><br>
    Course ID: <input type="number" name="course_id"><br>
    Fee: <input type="number" name="fee"><br>
    Roll No: <input name="rollno"><br>
    Phone: <input name="phone"><br>
    Address: <input name="address"><br>
    DOB: <input type="date" name="dob"><br>

    Status:
    <select name="status">
        <option>Active</option>
        <option>Inactive</option>
    </select><br>

    <input type="submit" name="add" value="Add Record">
</form>
<h3>Courses List</h3>
<?php
$result = mysqli_query($conn, "SELECT * FROM courses");
while ($row = mysqli_fetch_assoc($result)): ?>
    <form method="post" style="display:inline">
        <?= (int)$row['id'] ?> -
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <input name="title" value="<?= h($row['title']) ?>">
        <input name="duration" value="<?= h($row['duration']) ?>">
        <button name="update_course" value="1">Update</button>
        <button name="delete_course" value="<?= (int)$row['id'] ?>"
                onclick="return confirm('Delete this course?')">Delete</button>
    </form><br>
<?php endwhile; ?>

<h3>Students List</h3>
<?php
$result = mysqli_query($conn,
    "SELECT students.*, courses.title
     FROM students LEFT JOIN courses ON students.course_id = courses.id");
while ($row = mysqli_fetch_assoc($result)): ?>
    <form method="post" style="display:inline">
        <?= (int)$row['id'] ?> -
        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
        <input name="name" value="<?= h($row['name']) ?>">
        <?= h($row['title']) ?> -
        <input type="number" name="fee" value="<?= h($row['fee']) ?>">
        <button name="update_student" value="1">Update</button>
        <button name="delete_student" value="<?= (int)$row['id'] ?>"
                onclick="return confirm('Delete this student?')">Delete</button>
    </form><br>
<?php endwhile; ?>
</body>
</html>
<?php mysqli_close($conn); ?>