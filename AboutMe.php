<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = sha1(trim($_POST['password']));

    $stmt = $conn->prepare("SELECT id, username FROM teachers WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($teacher = $result->fetch_assoc()) {
        $_SESSION['teacher'] = $teacher['username'];
        $_SESSION['teacher_id'] = $teacher['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Me - Teacher Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .profile-photo {
            width: 180px;
            height: 180px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #007bff;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <a href="dashboard.php" class="btn btn-outline-secondary mb-4">← Back to Dashboard</a>

    <div class="text-center mb-4">
        <img src="<?= !empty($teacher['profile_photo']) ? htmlspecialchars($teacher['profile_photo']) : 'default_profile.jpg' ?>" class="profile-photo mb-3" alt="Profile Photo">
        <h2><?= htmlspecialchars($teacher['fullname'] ?? 'No name available') ?></h2>
        <p class="text-muted"><?= htmlspecialchars($teacher['email']) ?> | <?= htmlspecialchars($teacher['phone']) ?></p>
    </div>

    <h5>Biography</h5>
    <p><?= nl2br(htmlspecialchars($teacher['bio'])) ?></p>

    <h5>Degrees & Certifications</h5>
    <ul>
        <?php if (!empty($teacher['degree_bachelor'])): ?><li><?= htmlspecialchars($teacher['degree_bachelor']) ?></li><?php endif; ?>
        <?php if (!empty($teacher['degree_master'])): ?><li><?= htmlspecialchars($teacher['degree_master']) ?></li><?php endif; ?>
        <?php if (!empty($teacher['degree_phd'])): ?><li><?= nl2br(htmlspecialchars($teacher['degree_phd'])) ?></li><?php endif; ?>
    </ul>

    <h5>Subjects Taught</h5>
    <ul>
        <?php
        $classQuery = $conn->prepare("SELECT class_name FROM classes WHERE teacher_id = ?");
        $classQuery->bind_param("i", $teacher_id);
        $classQuery->execute();
        $subjects = $classQuery->get_result();
        if ($subjects->num_rows > 0) {
            while ($row = $subjects->fetch_assoc()) {
                echo "<li>" . htmlspecialchars($row['class_name']) . "</li>";
            }
        } else {
            echo "<li>No subjects found.</li>";
        }
        ?>
    </ul>

    <h5>Work Experience</h5>
    <p><?= nl2br(htmlspecialchars($teacher['experience'])) ?></p>

    <h5>Office Hours</h5>
    <p><?= nl2br(htmlspecialchars($teacher['office_hours'])) ?></p>
</div>
</body>
</html>
