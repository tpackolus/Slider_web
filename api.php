<?php
require 'db.php';
header('Content-Type: application/json');

// Vyberie aktívne slidy zoradené podľa pozície
$stmt = $pdo->query("SELECT * FROM slides WHERE active = 1 ORDER BY position ASC");
echo json_encode($stmt->fetchAll());
?>