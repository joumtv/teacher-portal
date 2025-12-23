<?php
session_start();
include 'config.php';

session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['teacher'];
$teacherQuery = $conn->query("SELECT id FROM teachers WHERE username='$username'");
$teacher = $teacherQuery->fetch_assoc();
$teacher_id = $teacher['id'];

// Notices
$noticesQuery = $conn->query("SELECT * FROM notices ORDER BY date_posted DESC LIMIT 5");

// Quick stats
$totalClasses = $conn->query("SELECT COUNT(*) as count FROM classes WHERE teacher_id = $teacher_id")->fetch_assoc()['count'];
$totalStudents = $conn->query("
    SELECT COUNT(*) as count FROM students 
    WHERE class_id IN (SELECT id FROM classes WHERE teacher_id = $teacher_id)
")->fetch_assoc()['count'];
$totalAssignments = $conn->query("
    SELECT COUNT(*) as count FROM assignment 
    WHERE teacher_id IN (SELECT id FROM classes WHERE teacher_id = $teacher_id)
")->fetch_assoc()['count'];

// Classes preview
$classesPreview = $conn->query("SELECT class_name FROM classes WHERE teacher_id = $teacher_id LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - Teacher Portal</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }
    .navbar-brand {
        font-weight: bold;
        font-size: 24px;
    }
    .hero {
        background-color: rgb(58, 47, 158);
        color: white;
        padding: 60px 0;
    }
    .intro-box {
        background-color: white;
        color: #000;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .stat-box {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        text-align: center;
    }
    .notice-card {
        background: #fff;
        padding: 15px;
        border-left: 4px solid #3a2f9e;
        margin-bottom: 10px;
        border-radius: 8px;
    }
    .section-title {
        font-weight: 600;
        margin-bottom: 20px;
    }
    .resources a {
        text-decoration: none;
        display: inline-block;
        margin: 10px 0;
        color: #3a2f9e;
    }
  </style>
</head>
<body>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand" href="dashboard.php">MyTeacherPortal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

        <!-- Teacher's Schedule -->
        <li class="nav-item mx-2">
          <a class="nav-link" href="upcomingClasses.php">
            <i class="fa-solid fa-calendar"></i> Teacher's Schedule
          </a>
        </li>

        <!-- Assignments Dropdown -->
        <li class="nav-item dropdown mx-2">
          <a class="nav-link dropdown-toggle" href="#" id="assignmentDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-book"></i> Assignments
          </a>
          <ul class="dropdown-menu" aria-labelledby="assignmentDropdown">
            <li><a class="dropdown-item" href="assignmentGrading.php"><i class="fa-solid fa-upload"></i> Assignment Topic</a></li>
            <li><a class="dropdown-item" href="view_submission.php"><i class="fa-solid fa-clipboard-check"></i> View Submissions</a></li>
          </ul>
        </li>

        <!-- Classroom -->
        <li class="nav-item mx-2">
          <a class="nav-link" href="studentsList.php">
            <i class="fa-solid fa-users"></i> Classroom
          </a>
        </li>

        <!-- Attendance -->
        <li class="nav-item mx-2">
          <a class="nav-link" href="attendanceTracking.php">
            <i class="fa-solid fa-user-check"></i> Attendance
          </a>
        </li>

        <!-- Uploads -->
        <li class="nav-item dropdown mx-2">
          <a class="nav-link dropdown-toggle" href="#" id="fileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-book"></i> Uploads Document
          </a>
          <ul class="dropdown-menu" aria-labelledby="uploadDropdown">
            <li><a class="dropdown-item" href="uploadfile.php"><i class="fa-solid fa-upload"></i> Upload Document</a></li>
            <li><a class="dropdown-item" href="viewUploads.php"><i class="fa-solid fa-clipboard-check"></i> Document uploaded </a></li>
          </ul>
        </li>

        <!-- Notices -->
        <li class="nav-item dropdown mx-2">
          <a class="nav-link dropdown-toggle" href="#" id="NoticesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa-solid fa-book"></i> Notices
          </a>
          <ul class="dropdown-menu" aria-labelledby="uploadDropdown">
            <li><a class="dropdown-item" href="notices.php"><i class="fa-solid fa-clipboard-check"></i> Write new Notification </a></li>
            <li><a class="dropdown-item" href="view_notices.php"><i class="fa-solid fa-clipboard-check"></i> View Notification </a></li>
          </ul>
        </li>

        <!-- About Me -->
        <!-- <li class="nav-item mx-2">
          <a class="nav-link" href="AboutMe.php">
            <i class="fa-solid fa-user"></i> About Me
          </a>
        </li> -->

        <!-- Logout -->
        <li class="nav-item mx-2">
          <a class="nav-link text-danger fw-bold" href="logout.php">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>



<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center g-4">
      <!-- <div class="col-md-5">
        <img src="teacher.jpg" alt="Teacher Image" class="img-fluid rounded">
      </div> -->
      <div class="col-md-8 offset-md-2">
        <div class="text-center">
          <h1 class="display-6">Welcome, Teacher <?= htmlspecialchars($username) ?></h1>
          <p class>Manage your classes, track attendance, grade assignments, and view important updates<br>all in one place!</p>
          <a href="upcomingClasses.php" class="btn btn-outline-light btn-lg mt-3">Upcoming Classes</a>
          <a href="assignmentGrading.php" class="btn btn-outline-light btn-lg mt-3">Grade Assignments</a>

        </div>
        <!-- <div class="intro-box">
          <h4>Welcome,Teacher <?= htmlspecialchars($username) ?>! 👋</h4>
          <p>Manage your classes, track attendance, grade assignments, and view important updates—all in one place!</p>
          <a href="attendanceTracking.php" class="btn btn-dark mt-3">Track Attendance</a>
        </div> -->
      </div>
    </div>
  </div>
</section>

<!-- NOTICES -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="section-title text-center">📢 Latest Notices</h3>
    <?php if ($noticesQuery->num_rows > 0): ?>
      <?php while ($notice = $noticesQuery->fetch_assoc()): ?>
        <div class="notice-card">
          <strong><?= htmlspecialchars($notice['title']) ?></strong><br>
          <small><?= date("F j, Y", strtotime($notice['date_posted'])) ?></small>
          <p class="mb-0"><?= htmlspecialchars($notice['content']) ?></p>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <div class="text-center text-muted">
        <p>No notices available at the moment.</p>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- QUICK STATS -->
<section class="py-5">
  <div class="container">
    <h3 class="section-title text-center">📊 Quick Stats</h3>
    <div class="row g-4 text-center">
      <div class="col-md-4">
        <div class="stat-box">
          <h4><?= $totalClasses ?></h4>
          <p>Total Classes</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-box">
          <h4><?= $totalStudents ?></h4>
          <p>Total Students</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="stat-box">
          <h4><?= $totalAssignments ?></h4>
          <p>Total Assignments</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- MY CLASSES -->
<section class="py-5">
  <div class="container">
    <h3 class="section-title text-center">🧑‍🏫 My Classes</h3>
    <div class="row justify-content-center">
      <?php while ($class = $classesPreview->fetch_assoc()): ?>
        <div class="col-md-4 mb-3">
          <div class="stat-box">
            <h5><?= htmlspecialchars($class['class_name']) ?></h5>
            <a href="studentsList.php?class=<?= urlencode($class['class_name']) ?>" class="btn btn-sm btn-primary mt-2">View Students</a>
          </div>
        </div>
      <?php endwhile; ?>
    </div>
  </div>
</section>

<!-- RESOURCES / TOOLS -->
<section class="py-5 bg-light">
  <div class="container">
    <h3 class="section-title text-center">🔗 Useful Resources</h3>
    <div class="row">
      <div class="col-md-6 resources">
        <a href="https://www.canva.com/education/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Canva for Education</a><br>
        <a href="https://classroom.google.com" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Google Classroom</a><br>
        <a href="https://www.khanacademy.org/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Khan Academy</a>
      </div>
      <div class="col-md-6 resources">
        <a href="https://www.teacherspayteachers.com/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Teachers Pay Teachers</a><br>
        <a href="https://quizizz.com/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Quizizz for Quizzes</a><br>
        <a href="https://padlet.com/" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square me-2"></i> Padlet Collaboration Board</a>
      </div>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
