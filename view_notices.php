<?php
// Connect to the database
include 'config.php'; // make sure this file sets up $conn

// Fetch all notices, newest first
$sql = "SELECT * FROM notices ORDER BY date_posted DESC";
$notices = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Notices</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f2f5;
      padding-top: 70px;
    }
    .notice-card {
      background: #fff;
      border-left: 5px solid #007bff;
      padding: 15px;
      margin-bottom: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .notice-title {
      font-size: 20px;
      font-weight: 600;
    }
    .notice-date {
      font-size: 14px;
      color: #6c757d;
    }
  </style>
</head>
<body>

<div class="container">
<a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-4">← Back to Dashboard</a>

  <h2 class="mb-4 text-center"> NOTIFICATION </h2>

  <?php if ($notices && $notices->num_rows > 0): ?>
    <?php while ($row = $notices->fetch_assoc()): ?>
      <div class="notice-card">
        <div class="notice-title"><?= htmlspecialchars($row['title']) ?></div>
        <div class="notice-date"><?= date('F j, Y', strtotime($row['date_posted'])) ?></div>
        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-muted text-center">No notices available at the moment.</p>
  <?php endif; ?>
</div>

</body>
</html>
