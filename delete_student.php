<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';
$id = $_GET['id'];

// Delete student attendance first (to avoid foreign key issues)
$conn->query("DELETE FROM attendance WHERE student_id=$id");

// Delete student
$conn->query("DELETE FROM students WHERE id=$id");

header("Location: manage_students.php");
exit;
?>
