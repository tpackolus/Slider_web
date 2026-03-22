<?php
session_start();
require 'db.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    die("Prístup zamietnutý");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'] ?? 'Bez názvu'; // Získanie názvu
    $type = $_POST['type'];
    $duration = (int)$_POST['duration'];
    $content = '';

    // 1. OBRÁZOK / VIDEO
    if ($type == 'image' || $type == 'video') {
        if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
            $uploadDir = 'uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

            $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '.' . $ext;
            $targetFile = $uploadDir . $filename;

            if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFile)) {
                $content = $targetFile;
            }
        }
    } 
    // 2. WEB
    else if ($type == 'website') {
        $content = $_POST['url_only'];
    } 
    // 3. TEXT (Summernote)
    else if ($type == 'text') {
        $content = $_POST['html_content'];
    }

    // Uloženie vrátane NÁZVU
    if ($content) {
        $stmt = $pdo->prepare("INSERT INTO slides (title, type, content, duration, position) VALUES (?, ?, ?, ?, 999)");
        $stmt->execute([$title, $type, $content, $duration]);
    }

    header("Location: admin.php");
    exit;
}
?>