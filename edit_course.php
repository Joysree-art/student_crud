<?php
include 'db.php';
$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $conn->query("UPDATE courses SET course_name='$name', course_duration='$duration' WHERE course_id=$id");
    header("Location: courses.php");
}

$result = $conn->query("SELECT * FROM courses WHERE course_id=$id");
$row = $result->fetch_assoc();
?>

<h2>Edit Course</h2>
<form method="POST">
    Name: <input type="text" name="name" value="<?= $row['course_name'] ?>" required><br>
    Duration: <input type="text" name="duration" value="<?= $row['course_duration'] ?>" required><br>
    <input type="submit" value="Update">
</form>
