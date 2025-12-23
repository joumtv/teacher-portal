<?php
session_start();
ob_start(); // Prevent output before header

include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['teacher'];
$teacherQuery = $conn->query("SELECT id FROM teachers WHERE username='$username'");
$teacher = $teacherQuery->fetch_assoc();
$teacher_id = $teacher['id'];

$selected_class = $_GET['class'] ?? '';
$students = [];

$classes = $conn->query("SELECT DISTINCT class_name FROM classes WHERE teacher_id = $teacher_id");

// Handle attendance submission             
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['attendance'])) {
    $class_name = $_POST['class'];

    // Get class_id
    $classStmt = $conn->prepare("SELECT id FROM classes WHERE class_name = ? AND teacher_id = ?");
    $classStmt->bind_param("si", $class_name, $teacher_id);
    $classStmt->execute();
    $classResult = $classStmt->get_result();
    $classData = $classResult->fetch_assoc();
    $class_id = $classData['id'];

    foreach ($_POST['attendance'] as $student_id => $status) {
        // Get student name
        $studentQuery = $conn->prepare("SELECT student_name FROM students WHERE id = ?");
        $studentQuery->bind_param("i", $student_id);
        $studentQuery->execute();
        $studentResult = $studentQuery->get_result();
        $student = $studentResult->fetch_assoc();
        $student_name = $student['student_name'];

        $date = $_POST['attendance_date'];
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, student_name, status, date, class_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("isssi", $student_id, $student_name, $status, $date, $class_id);        
        $stmt->execute();
    }

    header("Location: attendanceTracking.php?class=" . urlencode($class_name) . "&success=1");
    exit;
}

// Load students for selected class
if (!empty($selected_class)) {
    $studentsQuery = $conn->prepare("
        SELECT * FROM students 
        WHERE class_id = (
            SELECT id FROM classes 
            WHERE class_name = ? AND teacher_id = ? LIMIT 1
        )
    ");
    $studentsQuery->bind_param("si", $selected_class, $teacher_id);
    $studentsQuery->execute();
    $studentsResult = $studentsQuery->get_result();
    while ($row = $studentsResult->fetch_assoc()) {
        $students[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Attendance Tracking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Attendance Tracking</h3>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Attendance recorded successfully!</div>
    <?php endif; ?>

    <form method="GET" class="mb-4">
        <div class="input-group">
            <select name="class" class="form-select" required>
                <option value="">Select Class</option>
                <?php while ($row = $classes->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['class_name']) ?>" <?= $row['class_name'] === $selected_class ? 'selected' : '' ?>>
                        <?= htmlspecialchars($row['class_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn btn-primary">Load Students</button>
        </div>
    </form>

    <?php if ($selected_class && $students): ?>
        <form method="POST">
            <input type="hidden" name="class" value="<?= htmlspecialchars($selected_class) ?>">
            <div class="mb-3">
        <label for="attendance_date" class="form-label">Select Date</label>
        <input type="date" name="attendance_date" id="attendance_date" class="form-control" required>
    </div>
            <input type="hidden" name="class" value="<?= htmlspecialchars($selected_class) ?>">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Email</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td><?= htmlspecialchars($student['student_name']) ?></td>
                            <td><?= htmlspecialchars($student['email']) ?></td>
                            <td>
                                <select name="attendance[<?= $student['id'] ?>]" class="form-select" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                    <option value="Late">Late</option>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <button type="submit" class="btn btn-success">Submit Attendance</button>
        </form>
    <?php elseif ($selected_class): ?>
        <div class="alert alert-warning">No students found for this class.</div>
    <?php endif; ?>
</div>
</body>
</html>
