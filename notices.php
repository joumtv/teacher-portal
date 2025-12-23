<?php
include 'config.php'; 

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $date = date('Y-m-d');

    if (!empty($title) && !empty($content)) {
        $stmt = $conn->prepare("INSERT INTO notices (title, content, date_posted) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $title, $content, $date);

        if ($stmt->execute()) {
            $success = "Notice posted successfully!";
        } else {
            $error = "Error posting notice: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in both title and content.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post Notice</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      padding-top: 80px;
    }
    .container {
      max-width: 700px;
    }
    .card {
      padding: 20px;
      border-radius: 10px;
      background: #fff;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
  </style>
</head>
<body>

<div class="container">
<a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>

  <h2 class="mb-4 text-center">📝 Post a New Notice</h2>

  <?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
  <?php endif; ?>

  <div class="card">
    <form method="post">
      <div class="mb-3">
        <label for="title" class="form-label">Notice Title</label>
        <input type="text" class="form-control" id="title" name="title" required>
      </div>

      <div class="mb-3">
        <label for="content" class="form-label">Notice Content</label>
        <textarea class="form-control" id="content" name="content" rows="5" required></textarea>
      </div>

      <button type="submit" class="btn btn-primary w-100">Post Notice</button>
    </form>
  </div>
</div>

</body>
</html>
