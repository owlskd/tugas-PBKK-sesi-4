<?php
// File: update.php
// Mengupdate data user

require_once 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: read.php');
    exit;
}

// Ambil data user berdasarkan ID
try {
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        echo "User tidak ditemukan!";
        exit;
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}

// Proses update data
if ($_POST) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    
    try {
        $sql = "UPDATE users SET nama = ?, email = ?, alamat = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nama, $email, $alamat, $id]);
        
        echo "<h2>Data berhasil diupdate!</h2>";
        echo "<a href='read.php'>Lihat Data Users</a>";
    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { max-width: 400px; }
        input, textarea { width: 100%; padding: 8px; margin: 5px 0; }
        button { background: #007bff; color: white; padding: 10px 20px; border: none; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Edit User</h1>
    
    <form method="POST">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
        
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        
        <label>Alamat:</label>
        <textarea name="alamat" rows="3" required><?php echo htmlspecialchars($user['alamat']); ?></textarea>
        
        <button type="submit">Update User</button>
    </form>
    
    <br>
    <a href="read.php">Kembali ke Daftar Users</a>
</body>
</html>
