<?php
session_start();
include 'config.php';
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

// Week handling
$currentMonday = isset($_GET['week']) ? new DateTime($_GET['week']) : new DateTime('Monday this week');
$sunday = clone $currentMonday;
$sunday->modify('+6 days');

$start_date = $currentMonday->format('Y-m-d');
$end_date = $sunday->format('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['class_name'])) {
    $class_name = $_POST['class_name'];
    $class_date = $_POST['class_date'];
    $class_room = $_POST['class_room'];
    $shift = $_POST['shift'];
    $virtual_link = $_POST['virtual_link'];

    // Prepare the query to insert class without `class_time`
    $stmt = $conn->prepare("INSERT INTO classes (teacher_id, class_name, class_date, class_room, shift, virtual_link) 
                            VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $teacher_id, $class_name, $class_date, $class_room, $shift, $virtual_link);
    
    // Execute the query
    if ($stmt->execute()) {
        $_SESSION['success'] = "Schedule added successfully!";
        header("Location: " . $_SERVER['PHP_SELF'] . "?week=" . $currentMonday->format('Y-m-d'));
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}

// Date setup for weekly range
$currentMonday = isset($_GET['week']) ? new DateTime($_GET['week']) : new DateTime('Monday this week');
$sunday = clone $currentMonday;
$sunday->modify('+6 days');

// For navigation
$prevWeek = clone $currentMonday;
$prevWeek->modify('-7 days');
$nextWeek = clone $currentMonday;
$nextWeek->modify('+7 days');

$start_date = $currentMonday->format('Y-m-d');
$end_date = $sunday->format('Y-m-d');

// Fetch weekly classes
$sql = "SELECT * FROM classes 
        WHERE teacher_id = $teacher_id 
        AND class_date BETWEEN '$start_date' AND '$end_date'";
$result = $conn->query($sql);

// Organize by shift and day
$weekly_schedule = [];
while ($row = $result->fetch_assoc()) {
    $shift = $row['shift'];
    $day = date('l', strtotime($row['class_date']));
    $weekly_schedule[$shift][$day][] = $row;
}

$days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Weekly Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9f9f9;
        }
        .calendar-table th, .calendar-table td {
            text-align: center;
            vertical-align: top;
            border: 1px solid #dee2e6;
            padding: 10px;
        }
        .calendar-table th {
            background-color: #f83699;
            color: white;
        }
        .class-box {
            background: #ffe0f0;
            padding: 8px;
            margin-bottom: 5px;
            border-left: 5px solid #f83699;
            border-radius: 5px;
        }
        .shift-col {
            background: #fce4ec;
            font-weight: bold;
            width: 90px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">← Back to Dashboard</a>
        <h4 class="mb-0">Weekly Class Schedule</h4>
    </div>
    <div>
        <a href="?week=<?= $prevWeek->format('Y-m-d') ?>" class="btn btn-outline-primary btn-sm">Previous</a>
        <a href="?week=<?= $nextWeek->format('Y-m-d') ?>" class="btn btn-outline-primary btn-sm">Next</a>
        <button class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#addClassModal">Add Schedule</button>
    </div>
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table calendar-table">
            <thead>
                <tr>
                    <th>Shift</th>
                    <?php foreach ($days as $day): ?>
                        <th><?= $day ?><br><small><?= (clone $currentMonday)->modify($day === 'Monday' ? '0 days' : $day . ' this week')->format('M j') ?></small></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php for ($shift = 1; $shift <= 6; $shift++): ?>
                    <tr>
                        <td class="shift-col">Shift <?= $shift ?></td>
                        <?php foreach ($days as $day): ?>
                            <td>
                                <?php if (!empty($weekly_schedule[$shift][$day])): ?>
                                    <?php foreach ($weekly_schedule[$shift][$day] as $class): ?>
                                        <div class="class-box text-start">
                                            <strong><?= htmlspecialchars($class['class_name']) ?></strong><br>
                                            <strong><?= htmlspecialchars($class['class_room']) ?></strong><br>
                                            <a href="<?= htmlspecialchars($class['virtual_link']) ?>" class="btn btn-sm btn-primary" target="_blank">Join</a>
                                            <a href="roster.php?class_id=<?= $class['id'] ?>" class="btn btn-sm btn-outline-secondary">Roster</a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-muted small">—</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endfor; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="addClassModal" tabindex="-1" aria-labelledby="addClassModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addClassModalLabel">Add New Class</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-2">
              <label>Class Name</label>
              <input type="text" name="class_name" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Date</label>
              <input type="date" name="class_date" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Room</label>
              <input type="text" name="class_room" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Shift (1–6)</label>
              <input type="number" name="shift" min="1" max="6" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Virtual Link</label>
              <input type="url" name="virtual_link" class="form-control">
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Save Schedule</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
