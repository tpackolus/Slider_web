<?php
require 'db.php';
session_start();
if (!isset($_SESSION['logged_in'])) die();
// Prijatie JSON dát z JavaScriptu
$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    foreach ($data as $item) {
        $stmt = $pdo->prepare("UPDATE slides SET position = ? WHERE id = ?");
        $stmt->execute([$item['position'], $item['id']]);
    }
}
?>