<?php
include 'config.php';

// Fetch all teacher uploads
$uploads = $conn->query("SELECT * FROM teacher_uploads ORDER BY uploaded_at DESC");

// Fetch all notices
$notices = $conn->query("SELECT * FROM notices ORDER BY date_posted DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Portal - View Only</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  
  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
    }
    .hero {
      background: #e74c3c;
      color: white;
      padding: 60px 20px;
      text-align: center;
    }
    .hero h1 {
      font-size: 2.8rem;
    }
    .section {
      padding: 40px 20px;
    }
    .notice-card {
      background: white;
      padding: 15px;
      border-left: 5px solid #e74c3c;
      margin-bottom: 15px;
      border-radius: 5px;
    }
    .navbar {
      background-color: #e74c3c;
    }
    .navbar .nav-link,
    .navbar-brand {
      color: white !important;
      font-weight: 500;
    }
    .navbar .nav-link:hover {
      text-decoration: underline;
      color: #fff !important;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="student_index.php"><i class="fas fa-school me-2"></i>Student Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#studentNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="studentNavbar">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="student_index.php"><i class="fas fa-home me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link" href="upcomingClasses.php"><i class="fas fa-calendar-alt me-1"></i>Schedule</a></li>
        <li class="nav-item"><a class="nav-link" href="attendanceTracking.php"><i class="fas fa-clipboard-check me-1"></i>Attendance</a></li>
        <li class="nav-item"><a class="nav-link" href="viewUploads.php"><i class="fas fa-book me-1"></i>Books & Docs</a></li>
        <li class="nav-item"><a class="nav-link" href="viewGrades.php"><i class="fas fa-graduation-cap me-1"></i>Grades</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<div class="hero">
  <h1>Welcome to the Student Portal</h1>
  <p class="lead">Here you can view notices and resources uploaded by teachers.</p>
</div>

<!-- Notices Section -->
<div class="container section">
  <h3 class="mb-4">📢 Latest Notices</h3>
  <?php if ($notices->num_rows > 0): ?>
    <?php while ($n = $notices->fetch_assoc()): ?>
      <div class="notice-card">
        <strong><?= htmlspecialchars($n['title']) ?></strong><br>
        <small><?= date("F j, Y", strtotime($n['date_posted'])) ?></small>
        <p><?= htmlspecialchars($n['content']) ?></p>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="text-muted">No notices available right now.</p>
  <?php endif; ?>
</div>

<!-- Uploads Section -->
<div class="container section">
  <h3 class="mb-4">📁 Teacher Uploads</h3>
  <?php if ($uploads->num_rows > 0): ?>
    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>#</th>
          <th>Filename</th>
          <th>Uploaded At</th>
          <th>Download</th>
        </tr>
      </thead>
      <tbody>
        <?php $i = 1; while ($file = $uploads->fetch_assoc()): ?>
          <tr>
            <td><?= $i++ ?></td>
            <td><?= htmlspecialchars($file['filename']) ?></td>
            <td><?= date("F j, Y H:i", strtotime($file['uploaded_at'])) ?></td>
            <td>
              <a href="uploads/<?= urlencode($file['filename']) ?>" class="btn btn-sm btn-success" download>Download</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p class="text-muted">No uploaded files found.</p>
  <?php endif; ?>
</div>

<!-- Bootstrap Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
