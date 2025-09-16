<?php
include 'db.php';

$students = $conn->query("SELECT id, name FROM students ORDER BY name");
$courses = $conn->query("SELECT course_id, course_name FROM courses ORDER BY course_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $enrollment_date = $_POST['enrollment_date'];

    $stmt = $conn->prepare("INSERT INTO enrollments (student_id, course_id, enrollment_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $student_id, $course_id, $enrollment_date);

    if ($stmt->execute()) {
        header('Location: enrollments.php');
        exit;
    } else {
        $error = "Failed to add enrollment.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Enrollment</title>
</head>
<body>
    <h2>Add New Enrollment</h2>
    <a href="enrollments.php">Back to List</a><br><br>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post" action="">
        <label>Student:</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while ($student = $students->fetch_assoc()): ?>
                <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['name']) ?></option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Course:</label>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while ($course = $courses->fetch_assoc()): ?>
                <option value="<?= $course['course_id'] ?>"><?= htmlspecialchars($course['course_name']) ?></option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Enrollment Date:</label>
        <input type="date" name="enrollment_date" required>
        <br><br>

        <input type="submit" value="Add Enrollment">
    </form>
</body>
</html>
