<?php
include 'koneksi.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password_mentah = $_POST['password'];

$password_aman = password_hash($password_mentah, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
$stmt = $db->prepare($sql);
$stmt->execute([$name, $email, $password_aman]);

echo "Registrasi berhasil. <a href='login.php'>Login sekarang</a>";
?>