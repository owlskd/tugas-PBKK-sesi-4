<?php
// File: create.php
// Menambah data user baru

require_once 'db.php';

if ($_POST) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    
    try {
        $sql = "INSERT INTO users (nama, email, alamat) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $email, $alamat]);
        
        echo "<h2>Data berhasil ditambahkan!</h2>";
        echo "<a href='read.php'>Lihat Data Users</a>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Tambah User Baru</h1>
    
    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" required>
        
        <label>Email:</label>
        <input type="email" name="email" required>
        
        <label>Alamat:</label>
        <textarea name="alamat" rows="3" required></textarea>
        
        <button type="submit">Tambah User</button>
    </form>
    
    <br>
    <a href="read.php">Kembali ke Daftar Users</a>
</body>
</html>
