<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['assignment_id'])) {
    // Simulate "send" functionality - add real logic as needed
    header("Location: assignmentGrading.php?sent=1");
    exit;
}
?>
