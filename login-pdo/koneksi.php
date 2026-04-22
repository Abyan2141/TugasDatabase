<?php
$host = "localhost";
$dbname = "db_login";
$username = "root";
$password = "";

try {
    $db = new PDO("mysql:host=$host;port=3307;dbname=$dbname", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>