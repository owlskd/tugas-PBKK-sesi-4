<?php
// File: delete.php
// Menghapus data user

require_once 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: read.php');
    exit;
}

try {
    // Cek apakah user ada
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "<h2>User tidak ditemukan!</h2>";
        echo "<a href='read.php'>Kembali ke Daftar Users</a>";
        exit;
    }
    
    // Hapus data user
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    echo "<h2>Data user berhasil dihapus!</h2>";
    echo "<a href='read.php'>Kembali ke Daftar Users</a>";
    
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
