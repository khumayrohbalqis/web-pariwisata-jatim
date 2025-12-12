<?php
session_start();
include "koneksi.php"; // file koneksi ke database kamu

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user_email = $_SESSION['user'];
$destinasi = $_POST['destinasi'];
$gambar = $_POST['gambar'];
$deskripsi = $_POST['deskripsi'];

// Cek apakah sudah ada di favorit
$cek = $conn->prepare("SELECT * FROM favorit WHERE user_email=? AND destinasi=?");
$cek->bind_param("ss", $user_email, $destinasi);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows == 0) {
    // Belum ada -> simpan
    $stmt = $conn->prepare("INSERT INTO favorit (user_email, destinasi, gambar, deskripsi) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $user_email, $destinasi, $gambar, $deskripsi);
    $stmt->execute();
}

header("Location: favorit.php");
exit();
?>
