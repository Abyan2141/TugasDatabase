<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['user'];
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id_user]);
$user = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
</head>
<body>
    <div class="container">
        <h2>EDIT PROFIL USER</h2>
        
        <form action="proses_update.php" method="POST">
            <label>Nama Baru:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required><br><br>

            <label>Email Baru:</label><br>
            <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required><br><br>

            <button type="submit" name="update_profil">Simpan Perubahan</button>
        </form>
        
        <br>
        <a href="profile.php">Kembali ke Profil</a>
    </div>
</body>
</html>