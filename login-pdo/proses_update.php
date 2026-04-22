<?php
include 'koneksi.php';
session_start();

if (isset($_POST['update_profil'])) {
    $id_user = $_SESSION['user'];
    $name = htmlspecialchars($_POST['name']); 
    $email = htmlspecialchars($_POST['email']);

    try {
        $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $email, $id_user]);

        echo "Profil berhasil diperbarui! <a href='profile.php'>Lihat Profil</a>";
    } catch (PDOException $e) {
        echo "Gagal memperbarui data: " . $e->getMessage();
    }
} else {
    header("Location: index.php");
    exit;
}
?>