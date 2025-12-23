<?php
session_start();
include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}


$class_id = intval($_GET['class_id']);

// Add student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['student_name'], $_POST['email'])) {
    $name = $_POST['student_name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("INSERT INTO students (class_id, student_name, email) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $class_id, $name, $email);
    $stmt->execute();
    header("Location: manageStudents.php?class_id=$class_id&added=1");
    exit;
}

// Delete student
if (isset($_GET['delete'])) {
    $student_id = intval($_GET['delete']);
    $conn->query("DELETE FROM students WHERE id = $student_id AND class_id = $class_id");
    header("Location: manageStudents.php?class_id=$class_id&deleted=1");
    exit;
}

$students = $conn->query("SELECT * FROM students WHERE class_id = $class_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <h4>Manage Students for Class ID: <?= $class_id ?></h4>

    <a href="studentsList.php" class="btn btn-outline-secondary mb-3">← Back to Subjects</a>

    <?php if (isset($_GET['added'])): ?>
        <div class="alert alert-success">Student added successfully!</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-warning">Student removed!</div>
    <?php endif; ?>

    <form method="POST" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="student_name" class="form-control" placeholder="Student Name" required>
        </div>
        <div class="col-md-5">
            <input type="email" name="email" class="form-control" placeholder="Student Email">
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Add</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Added At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($student = $students->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($student['student_name']) ?></td>
                    <td><?= htmlspecialchars($student['email']) ?></td>
                    <td><?= $student['added_at'] ?></td>
                    <td>
                        <a href="?class_id=<?= $class_id ?>&delete=<?= $student['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Remove this student?')">Remove</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            <?php if ($students->num_rows === 0): ?>
                <tr><td colspan="4" class="text-center">No students in this class yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
