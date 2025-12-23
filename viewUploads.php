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

// Get uploaded files for this teacher
$filesQuery = $conn->query("SELECT * FROM teacher_uploads WHERE teacher_id = $teacher_id ORDER BY uploaded_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Uploads - Teacher Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4 text-center">📁 My Uploaded Files</h2>

    <?php if ($filesQuery->num_rows > 0): ?>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>File Name</th>
                    <th>Uploaded At</th>
                    <th>Download</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($file = $filesQuery->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($file['filename']) ?></td>
                        <td><?= date("F j, Y H:i", strtotime($file['uploaded_at'])) ?></td>
                        <td>
                            <a href="uploads/<?= urlencode($file['filename']) ?>" class="btn btn-sm btn-primary" download>
                                Download
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-info text-center">
            You haven't uploaded any files yet.
        </div>
    <?php endif; ?>

    <div class="mt-4 text-center">
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
