<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

// Fetch students
$students = $conn->query("SELECT * FROM students ORDER BY roll_no ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="index.css">
    
</head>
<body>
<h2>Mark Attendance</h2>
<p>
    <a href="add_student.php">➕ Add New Student</a> | 
    <a href="view.php">📄 View Attendance</a> | 
    <a href="logout.php">🚪 Logout</a>
    | <a href="manage_students.php">👥 Manage Students</a>

</p>

<p>Logged in as: <?= $_SESSION['teacher'] ?> | <a href="logout.php">Logout</a></p>

<form action="save_attendance.php" method="POST">
    <label>Select Date:</label>
    <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Roll No</th>
            <th>Name</th>
            <th>Status</th>
        </tr>
        <?php while($row = $students->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['roll_no'] ?></td>
            <td><?= $row['name'] ?></td>
            <td>
                <input type="radio" name="status[<?= $row['id'] ?>]" value="Present" required> Present
                <input type="radio" name="status[<?= $row['id'] ?>]" value="Absent"> Absent
            </td>
        </tr>
        <?php } ?>
    </table>
    <br>
    <button type="submit">Save Attendance</button>
</form>
<br>
<a href="view.php">View Attendance</a>
</body>
</html>
