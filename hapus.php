<?php
include 'config.php';

// Pastikan session sudah aktif (jika config.php belum menyalakannya)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pengaman tambahan: pastikan hanya guru atau role berwenang yang bisa menghapus data
if (empty($_SESSION['login']) || $_SESSION['role'] !== 'guru') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Hapus absensi siswa terlebih dahulu (Foreign Key Guard)
    $stmt_absensi = $conn->prepare("DELETE FROM absensi WHERE id_siswa = ?");
    $stmt_absensi->bind_param("i", $id);
    $stmt_absensi->execute();
    $stmt_absensi->close();

    // 2. Baru hapus data utama di tabel siswa
    $stmt_siswa = $conn->prepare("DELETE FROM siswa WHERE id = ?");
    $stmt_siswa->bind_param("i", $id);
    $stmt_siswa->execute();
    $stmt_siswa->close();
}

// Kembalikan ke halaman utama setelah berhasil menghapus
header("Location: index.php?mode=edit");
exit;
?>