<?php
include 'db.php';

// Fetch all students
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <style>
        body {
            background: linear-gradient(135deg, #6bb9f0, #87CEEB); /* Soft gradient background */
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 50px 20px;
            background-color: rgba(255, 255, 255, 0.85); /* Semi-transparent white bg */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); /* Subtle shadow */
            max-width: 900px;
            margin: 40px auto;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        .add-link {
            margin-bottom: 20px;
            background-color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
            transition: 0.3s;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: #4B0082;
            font-weight: bold;
            text-decoration: none;
        }

        .add-link:hover {
            background-color: #f0f0f0;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px 15px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
            color: #333;
        }

        /* Mouse hover effect on table rows */
        table tr:hover {
            background-color: #f9f9f9;
            cursor: pointer;
        }

        /* Stylish Edit and Delete buttons */
        .edit-btn, .delete-btn {
            padding: 6px 12px;
            border-radius: 5px;
            font-weight: bold;
            color: white;
            text-decoration: none;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
            margin: 0 5px;
        }

        .edit-btn {
            background-color: #28a745;
        }

        .edit-btn:hover {
            background-color: #218838;
        }

        .delete-btn {
            background-color: #dc3545;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        /* Watermark style */
        .watermark {
            margin-top: 40px;
            font-size: 24px;
            color: rgba(0, 0, 0, 0.1);
            text-align: center;
            font-weight: bold;
            user-select: none;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Student List</h2>
    <a href="add.php" class="add-link">➕ Add New Student</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php
        if(mysqli_num_rows($result) > 0){
            while($row = mysqli_fetch_assoc($result)){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['name']."</td>";
                echo "<td>".$row['email']."</td>";
                echo "<td>".$row['phone']."</td>";
                echo "<td>
                        <a href='edit.php?id=".$row['id']."' class='edit-btn'>Edit</a>
                        <a href='delete.php?id=".$row['id']."' class='delete-btn' onclick=\"return confirm('Are you sure want to delete this record?');\">Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No records found.</td></tr>";
        }
        ?>
    </table>

    <!-- Watermark -->
    <div class="watermark">Student Management System</div>
</div>

</body>
</html>
