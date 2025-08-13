<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $roll_no = trim($_POST['roll_no']);

    // Check if roll number already exists
    $check = $conn->prepare("SELECT * FROM students WHERE roll_no=?");
    $check->bind_param("s", $roll_no);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "❌ Roll number already exists!";
    } else {
        $stmt = $conn->prepare("INSERT INTO students (name, roll_no) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $roll_no);
        if ($stmt->execute()) {
            $success = "✅ Student added successfully!";
        } else {
            $error = "⚠️ Error adding student.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="add_student.css">
</head>
<body>

<div class="container">
    <h2>Add Student</h2>
    <p>Logged in as: <strong><?= $_SESSION['teacher'] ?></strong> | 
       <a href="logout.php">Logout</a></p>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    <?php if (!empty($success)) echo "<div class='success'>$success</div>"; ?>

    <form method="POST">
        <label>Student Name:</label>
        <input type="text" name="name" placeholder="Enter student name" required>

        <label>Roll No:</label>
        <input type="text" name="roll_no" placeholder="Enter roll number" required>

        <button type="submit">➕ Add Student</button>
    </form>

    <a class="back-link" href="index.php">⬅ Back to Attendance</a>
</div>

</body>
</html>
