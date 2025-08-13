<?php
include 'db.php';

// Search & Filter
$search = "";
$date_filter = "";
$where = [];

if (isset($_GET['search']) && $_GET['search'] !== "") {
    $search = trim($_GET['search']);
    $where[] = "(s.name LIKE '%$search%' OR s.roll_no LIKE '%$search%')";
}

if (isset($_GET['date']) && $_GET['date'] !== "") {
    $date_filter = $_GET['date'];
    $where[] = "a.date = '$date_filter'";
}

$where_sql = count($where) > 0 ? "WHERE " . implode(" AND ", $where) : "";

$records = $conn->query("
    SELECT s.roll_no, s.name, a.date, a.status
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    $where_sql
    ORDER BY a.date DESC
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Attendance Records</title>
    <link rel="stylesheet" href="view.css">
</head>
<body>
<div class="container">
    <h2>📅 Attendance Records</h2>

    <div class="filters">
        <form method="GET">
            <input type="date" name="date" value="<?= htmlspecialchars($date_filter) ?>">
            <input type="text" name="search" placeholder="🔍 Search name/roll no" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Filter</button>
            <a href="view_attendance.php" class="reset">Reset</a>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Roll No</th>
                <th>Name</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($records->num_rows > 0): ?>
            <?php while($row = $records->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['date'] ?></td>
                <td><?= $row['roll_no'] ?></td>
                <td><?= $row['name'] ?></td>
                <td class="<?= strtolower($row['status']) ?>">
                    <?= $row['status'] ?>
                </td>
            </tr>
            <?php } ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align:center;">No records found</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <br>
    <a href="index.php" class="btn">➕ Mark New Attendance</a>
</div>
</body>
</html>
