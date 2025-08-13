<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
    $stmt = $conn->prepare("SELECT * FROM students WHERE name LIKE ? OR roll_no LIKE ? ORDER BY roll_no ASC");
    $like = "%$search%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $students = $stmt->get_result();
} else {
    $students = $conn->query("SELECT * FROM students ORDER BY roll_no ASC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="manage_students.css">
</head>
<body>
<div class="container">
    <h2>👥 Manage Students</h2>
    <p>Logged in as: <b><?= $_SESSION['teacher'] ?></b></p>

    <div class="top-bar">
        <form method="GET">
            <input type="text" name="search" placeholder="🔍 Search student..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
        <div>
            <a href="add_student.php" class="btn add">➕ Add Student</a>
            <a href="index.php" class="btn">📅 Mark Attendance</a>
            <a href="logout.php" class="btn logout">🚪 Logout</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Roll No</th>
                <th>Name</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($students->num_rows > 0): ?>
                <?php while($row = $students->fetch_assoc()) { ?>
                <tr>
                    <td><?= $row['roll_no'] ?></td>
                    <td><?= $row['name'] ?></td>
                    <td>
                        <a href="edit_student.php?id=<?= $row['id'] ?>" class="edit">✏ Edit</a>
                        <a href="delete_student.php?id=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this student?')">🗑 Delete</a>
                    </td>
                </tr>
                <?php } ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">No students found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
