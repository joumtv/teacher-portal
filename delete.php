<?php
session_start();
include 'config.php';

if (!isset($_SESSION['teacher'])) {
    header("Location: index.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $fileQuery = $conn->query("SELECT * FROM files WHERE id=$id");
    if ($fileQuery->num_rows > 0) {
        $file = $fileQuery->fetch_assoc();
        $filePath = 'uploads/' . $file['filename'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $conn->query("DELETE FROM files WHERE id=$id");
    }
}

header("Location: dashboard.php");
?>