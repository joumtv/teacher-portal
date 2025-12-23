<?php
session_start();
include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['teacher'];

// Get teacher ID
$teacherQuery = $conn->query("SELECT id FROM teachers WHERE username = '$username'");
$teacher = $teacherQuery->fetch_assoc();
$teacher_id = $teacher['id'];

// Fetch assignments related to this teacher
$assignmentsQuery = $conn->query("SELECT * FROM assignment WHERE teacher_id = $teacher_id ORDER BY due_date DESC");

// Handle file download for students' submissions
if (isset($_GET['download'])) {
    $submission_id = intval($_GET['download']);
    $submissionQuery = $conn->query("SELECT * FROM submissions WHERE id = $submission_id");
    $submission = $submissionQuery->fetch_assoc();

    if ($submission) {
        $filePath = $submission['file_path'];
        if (file_exists($filePath)) {
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
            readfile($filePath);
            exit;
        } else {
            echo "File not found.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment Submissions - Teacher Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4 text-center">📁 Assignment Submissions</h2>

    <?php if ($assignmentsQuery->num_rows > 0): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Assignment Title</th>
                    <th>Class</th>
                    <th>Submitted By</th>
                    <th>Submission Date</th>
                    <th>File</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($assignment = $assignmentsQuery->fetch_assoc()):
                    $assignment_id = $assignment['id'];
                    // Get submissions for the current assignment
                    $submissionsQuery = $conn->query("SELECT * FROM submissions WHERE assignment_id = $assignment_id ORDER BY submitted_at DESC");

                    while ($submission = $submissionsQuery->fetch_assoc()):
                ?>
                    <tr>
                        <td><?= $submission['id'] ?></td>
                        <td><?= htmlspecialchars($assignment['title']) ?></td>
                        <td><?= htmlspecialchars($assignment['class_name']) ?></td>
                        <td><?= htmlspecialchars($submission['student_name']) ?></td>
                        <td><?= date("F j, Y H:i", strtotime($submission['submitted_at'])) ?></td>
                        <td>
                            <a href="view_assignmentUpload.php?download=<?= $submission['id'] ?>" class="btn btn-sm btn-primary">Download</a>
                        </td>
                        <td>
                            <!-- You can add more actions like grading here -->
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">
            No assignments submitted yet.
        </div>
    <?php endif; ?>

    <div class="mt-4 text-center">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
