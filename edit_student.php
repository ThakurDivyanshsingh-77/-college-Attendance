<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
$id = $_GET['id'];

// Fetch student data
$stmt = $conn->prepare("SELECT * FROM students WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $roll_no = trim($_POST['roll_no']);

    // Check duplicate roll no
    $check = $conn->prepare("SELECT * FROM students WHERE roll_no=? AND id!=?");
    $check->bind_param("si", $roll_no, $id);
    $check->execute();
    $res = $check->get_result();
    if ($res->num_rows > 0) {
        $error = "Roll number already exists!";
    } else {
        $update = $conn->prepare("UPDATE students SET name=?, roll_no=? WHERE id=?");
        $update->bind_param("ssi", $name, $roll_no, $id);
        if ($update->execute()) {
            header("Location: manage_students.php");
            exit;
        } else {
            $error = "Error updating student.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="edit_student.css">
</head>
<body>
    <body>
<div class="container">
    <h2>Edit Student</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <label>Student Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

        <label>Roll No:</label>
        <input type="text" name="roll_no" value="<?= htmlspecialchars($student['roll_no']) ?>" required>

        <button type="submit">Update</button>
    </form>
    <a href="manage_students.php">⬅ Back to Manage Students</a>
</div>
</body>

 
</html>
