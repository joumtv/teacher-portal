<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['teacher'];
$teacherQuery = $conn->query("SELECT id FROM teachers WHERE username='$username'");
$teacher = $teacherQuery->fetch_assoc();
$teacher_id = $teacher['id'];

// Add assignment
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $due_date = $_POST['due_date'];
    $class_name = $_POST['class_name'];
    $link = $_POST['link'];

    $stmt = $conn->prepare("INSERT INTO assignment (teacher_id, title, description, due_date, class_name, link, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("isssss", $teacher_id, $title, $description, $due_date, $class_name, $link);
    if ($stmt->execute()) {
        header("Location: assignmentGrading.php?success=1");
        exit;
    }
}

// Delete assignment
if (isset($_GET['delete'])) {
    $assignment_id = intval($_GET['delete']);
    $conn->query("DELETE FROM assignment WHERE id = $assignment_id AND teacher_id = $teacher_id");
    header("Location: assignmentGrading.php?deleted=1");
    exit;
}

// Fetch all assignments
$assignment = $conn->query("SELECT * FROM assignment WHERE teacher_id = $teacher_id ORDER BY due_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment Grading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <a href="dashboard.php" class="btn btn-outline-secondary btn-sm mb-4">← Back to Dashboard</a>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Assignments</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Assignment</button>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">✅ Assignment added successfully!</div>
    <?php elseif (isset($_GET['deleted'])): ?>
        <div class="alert alert-warning">🗑️ Assignment deleted.</div>
    <?php elseif (isset($_GET['sent'])): ?>
        <div class="alert alert-info">📢 Assignment sent to students.</div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Class</th>
                    <th>Description</th>
                    <th>Due Date</th>
                    <th>Link / Topic</th>
                    <th>Created</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $assignment->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td><?= htmlspecialchars($row['class_name']) ?></td>
                        <td><?= htmlspecialchars($row['description']) ?></td>
                        <td><?= htmlspecialchars($row['due_date']) ?></td>
                        <td>
                            <?php if (!empty($row['link'])): ?>
                                <a href="<?= htmlspecialchars($row['link']) ?>" target="_blank">🔗 View</a>
                            <?php else: ?>
                                <em class="text-muted">None</em>
                            <?php endif; ?>
                        </td>
                        <td><?= date("M j, Y", strtotime($row['created_at'])) ?></td>
                        <td>
                            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Delete this assignment?')">Delete</a>
                            <form method="post" action="send_assignment.php" style="display:inline;">
                                <input type="hidden" name="assignment_id" value="<?= $row['id'] ?>">
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                <?php if ($assignment->num_rows === 0): ?>
                    <tr><td colspan="7" class="text-center text-muted">No assignments found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Assignment -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add New Assignment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <div class="mb-2">
              <label>Title</label>
              <input type="text" name="title" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Class Name</label>
              <input type="text" name="class_name" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Description</label>
              <textarea name="description" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-2">
              <label>Due Date</label>
              <input type="date" name="due_date" class="form-control" required>
          </div>
          <div class="mb-2">
              <label>Link / Topic</label>
              <input type="text" name="link" class="form-control" placeholder="e.g. https://example.com or topic name">
          </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save Assignment</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
