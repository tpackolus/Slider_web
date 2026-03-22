<?php
// db.php - Konfigurácia pripojenia k databáze

$host = 'localhost';
$db   = 'mh496vd_slider';     // Názov databázy z obrázka
$user = 'pacmann';             // Používateľ z obrázka
$pass = 'D~dj5iuy2n?P9oiX';   // Heslo z obrázka
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Hlásenie chýb
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Výsledky ako asociatívne pole
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Ak sa nepodarí pripojiť, vypíše chybu
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>