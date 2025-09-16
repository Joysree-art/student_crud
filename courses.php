<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$result = $conn->query("SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Courses</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6dd5fa, #2980b9);
        }
        .container {
            max-width: 900px;
            margin: 50px auto;
            background: rgba(255, 255, 255, 0.85);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.2);
            text-align: center;
            position: relative;
        }
        h2 {
            margin-bottom: 20px;
        }
        a.add-course {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 16px;
            background-color: #7b5cff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        a.add-course:hover {
            background-color: #5a3dbf;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 5px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #f2f2f2;
            font-weight: bold;
        }
        tr:hover {
            background-color: #f0f8ff;
            cursor: pointer;
        }
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 4px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin: 0 5px;
            transition: background-color 0.3s ease;
            display: inline-block;
        }
        .btn-edit {
            background-color: #28a745;
        }
        .btn-edit:hover {
            background-color: #218838;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>All Courses</h2>
        <a href="add_course.php" class="add-course">+ Add Course</a>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Actions</th>
            </tr>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['course_id']) ?></td>
                    <td><?= htmlspecialchars($row['course_name']) ?></td>
                    <td><?= htmlspecialchars($row['course_duration']) ?></td>
                    <td>
                        <a href="edit_course.php?id=<?= $row['course_id'] ?>" class="btn-edit">Edit</a>
                        <a href="delete_course.php?id=<?= $row['course_id'] ?>" onclick="return confirm('Delete this course?')" class="btn-delete">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">No courses found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
