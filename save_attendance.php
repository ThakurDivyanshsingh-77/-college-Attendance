<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$date = $_POST['date'];

// Check if already marked
$check = $conn->prepare("SELECT * FROM attendance WHERE date=?");
$check->bind_param("s", $date);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo "Attendance for $date is already marked! <a href='index.php'>Go Back</a>";
    exit;
}

foreach($_POST['status'] as $student_id => $status) {
    $stmt = $conn->prepare("INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $student_id, $date, $status);
    $stmt->execute();
}

echo "Attendance Saved for $date! <a href='index.php'>Go Back</a>";
?>
