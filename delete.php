<?php
session_start();
require 'db.php';

if (!isset($_SESSION['logged_in'])) {
    die("Prístup zamietnutý");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT content, type FROM slides WHERE id = ?");
    $stmt->execute([$id]);
    $slide = $stmt->fetch();

    if ($slide) {
        if (($slide['type'] == 'image' || $slide['type'] == 'video') && file_exists($slide['content'])) {
            unlink($slide['content']);
        }
        $pdo->prepare("DELETE FROM slides WHERE id = ?")->execute([$id]);
    }
}

header("Location: admin.php");
exit;
?>