<?php
session_start();
require '../config/koneksi.php';

// Cek admin dan method
if (!isset($_SESSION['admin_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

// Validasi data POST
if (!isset($_POST['id']) || !isset($_POST['status_verifikasi'])) {
    header("Location: pendaftar.php?error=Data tidak lengkap");
    exit();
}

$id = $_POST['id'];
$status = $_POST['status_verifikasi'];
$catatan = isset($_POST['catatan_revisi']) ? trim($_POST['catatan_revisi']) : '';

// Validasi status
$allowed_status = ['menunggu', 'diverifikasi', 'ditolak', 'revisi'];
if (!in_array($status, $allowed_status)) {
    header("Location: verifikasi.php?id={$id}&error=Status tidak valid");
    exit();
}

try {
    $stmt = $db->prepare("UPDATE calon_siswa SET status_verifikasi = ?, catatan_revisi = ? WHERE id = ?");
    $stmt->execute([$status, $catatan, $id]);

    // Redirect kembali ke halaman daftar pendaftar dengan pesan sukses
    header("Location: pendaftar.php?success=Status pendaftar berhasil diperbarui");
    exit();

} catch (PDOException $e) {
    // Jika ada error, kembali ke halaman verifikasi dengan pesan error
    header("Location: verifikasi.php?id={$id}&error=Gagal memperbarui status: " . $e->getMessage());
    exit();
}

?>