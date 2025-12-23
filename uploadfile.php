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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    $uploadDir = "uploads/";
    $filename = basename($file['name']);
    $targetPath = $uploadDir . $filename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO teacher_uploads (teacher_id, filename, uploaded_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("is", $teacher_id, $filename);
        
        if ($stmt->execute()) {
            echo "<script>alert('✅ File uploaded successfully.'); window.location.href='viewUploads.php';</script>";
        } else {
            echo "<script>alert('❌ Failed to insert file record into database.');</script>";
        }
    } else {
        echo "<script>alert('❌ Failed to move uploaded file.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Upload File - Teacher Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
  <h2 class="mb-4 text-center">📤 Upload a File for your Students</h2>
  <p class="text-center">Upload your assignment files here.</p>
  <form action="" method="POST" enctype="multipart/form-data" class="text-center">
    <input type="file" name="file" required class="form-control mb-3" style="max-width: 400px; margin: auto;">
    <button type="submit" class="btn btn-primary">Upload</button>
  </form>

  <div class="mt-4 text-center">
    <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
  </div>
</div>
</body>
</html>
