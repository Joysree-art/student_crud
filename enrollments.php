<?php
include 'db.php'; // Database connection

// Enrollment list query with ascending order by enrollment_id
$sql = "SELECT e.enrollment_id, s.name AS student_name, c.course_name, e.enrollment_date 
        FROM enrollments e 
        JOIN students s ON e.student_id = s.id 
        JOIN courses c ON e.course_id = c.course_id 
        ORDER BY e.enrollment_id ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrollments List</title>
    <style>
        /* পুরো পেজের সুন্দর গ্রেডিয়েন্ট ব্যাকগ্রাউন্ড */
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #6dd5fa, #2980b9);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* container সেমি-ট্রান্সপারেন্ট ব্যাকগ্রাউন্ড আর শ্যাডো সহ, মাঝখানে সেন্টার */
        .container {
            background: rgba(255, 255, 255, 0.85);
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
            width: 90%;
            max-width: 1000px;
            box-sizing: border-box;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        /* Add New Enrollment লিঙ্ক বাটনের মতো দেখাবে */
        a.add-enrollment {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background-color: #7b5cff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        a.add-enrollment:hover {
            background-color: #5a3dbf;
        }

        /* টেবিল ডিজাইন */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            table-layout: fixed;
        }

        thead tr {
            background-color: #f2f2f2;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            word-wrap: break-word;
        }

        tbody tr:hover {
            background-color: #f0f8ff;
            cursor: pointer;
        }

        /* Edit/Delete বাটন স্টাইল */
        a.edit-btn, a.delete-btn {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            text-decoration: none;
            margin: 0 5px;
            display: inline-block;
            transition: background-color 0.3s ease;
            font-size: 14px;
        }
        a.edit-btn {
            background-color: #28a745;
        }
        a.edit-btn:hover {
            background-color: #218838;
        }
        a.delete-btn {
            background-color: #dc3545;
        }
        a.delete-btn:hover {
            background-color: #c82333;
        }

        /* Responsive */
        @media (max-width: 600px) {
            th, td {
                font-size: 12px;
                padding: 8px 10px;
            }
            a.add-enrollment {
                padding: 8px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Enrollments</h2>
        <a href="add_enrollment.php" class="add-enrollment">Add New Enrollment</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Student Name</th>
                    <th>Course Name</th>
                    <th>Enrollment Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['enrollment_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['student_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['course_name']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['enrollment_date']) . "</td>";
                        echo "<td>
                                <a href='edit_enrollment.php?id=" . $row['enrollment_id'] . "' class='edit-btn'>Edit</a> 
                                <a href='delete_enrollment.php?id=" . $row['enrollment_id'] . "' onclick=\"return confirm('Are you sure you want to delete this enrollment?');\" class='delete-btn'>Delete</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No enrollments found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>
