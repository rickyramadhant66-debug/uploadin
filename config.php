<?php
// Pastikan session belum berjalan sebelum memulainya
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pengaturan Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "absensi_db"; // Sudah disesuaikan dengan database kamu

// Membuat koneksi menggunakan Object-Oriented (mysqli)
$conn = new mysqli($host, $user, $pass, $db);

// Cek apakah koneksi berhasil atau gagal
if ($conn->connect_error) {
    die("Koneksi ke database gagal: " . $conn->connect_error);
}
?>