<?php
session_start();
include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['teacher'];
$teacherQuery = $conn->query("SELECT id FROM teachers WHERE username='$username'");
$teacher = $teacherQuery->fetch_assoc();
$teacher_id = $teacher['id'];

$classes = $conn->query("SELECT id, class_name FROM classes WHERE teacher_id = $teacher_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Classroom Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
        <span></span> <!-- Placeholder to keep spacing -->
    </div>

    <h3>Classroom Management - Subjects</h3>
    <ul class="list-group">
        <?php while ($row = $classes->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= htmlspecialchars($row['class_name']) ?>
                <a href="manageStudents.php?class_id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Manage Students</a>
            </li>
        <?php endwhile; ?>
    </ul>
</div>
</body>
</html>
