<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $conn->query("INSERT INTO courses (course_name, course_duration) VALUES ('$name', '$duration')");
    header("Location: courses.php");
}
?>

<h2>Add Course</h2>
<form method="POST">
    Name: <input type="text" name="name" required><br>
    Duration: <input type="text" name="duration" required><br>
    <input type="submit" value="Add">
</form>
