<?php
include 'db.php';

if (!isset($_GET['id'])) {
    header('Location: enrollments.php');
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM enrollments WHERE enrollment_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$enrollment = $result->fetch_assoc();

if (!$enrollment) {
    echo "Enrollment not found!";
    exit;
}

$students = $conn->query("SELECT id, name FROM students ORDER BY name");
$courses = $conn->query("SELECT course_id, course_name FROM courses ORDER BY course_name");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $course_id = $_POST['course_id'];
    $enrollment_date = $_POST['enrollment_date'];

    $stmt = $conn->prepare("UPDATE enrollments SET student_id = ?, course_id = ?, enrollment_date = ? WHERE enrollment_id = ?");
    $stmt->bind_param("iisi", $student_id, $course_id, $enrollment_date, $id);

    if ($stmt->execute()) {
        header('Location: enrollments.php');
        exit;
    } else {
        $error = "Failed to update enrollment.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Enrollment</title>
</head>
<body>
    <h2>Edit Enrollment</h2>
    <a href="enrollments.php">Back to List</a><br><br>

    <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post" action="">
        <label>Student:</label>
        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while ($student = $students->fetch_assoc()): ?>
                <option value="<?= $student['id'] ?>" <?= $student['id'] == $enrollment['student_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($student['name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Course:</label>
        <select name="course_id" required>
            <option value="">Select Course</option>
            <?php while ($course = $courses->fetch_assoc()): ?>
                <option value="<?= $course['course_id'] ?>" <?= $course['course_id'] == $enrollment['course_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($course['course_name']) ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>Enrollment Date:</label>
        <input type="date" name="enrollment_date" value="<?= $enrollment['enrollment_date'] ?>" required>
        <br><br>

        <input type="submit" value="Update Enrollment">
    </form>
</body>
</html>
