<?php
// File: db.php
// Koneksi ke database MySQL

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'db_user';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Koneksi database berhasil!";
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
