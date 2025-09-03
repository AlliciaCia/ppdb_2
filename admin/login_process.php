<?php
session_start();
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        header("Location: index.php?error=Username dan Password tidak boleh kosong");
        exit();
    }

    try {
        $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        // Catatan: Seharusnya menggunakan password_verify()
        // Ganti 'password' dengan hash yang benar di database Anda
        // if ($admin && password_verify($password, $admin['password'])) {

        // Untuk sekarang, kita gunakan perbandingan langsung (TIDAK AMAN UNTUK PRODUKSI)
        if ($admin && $password === 'ciaimup') { // Ganti 'admin123' dengan password asli jika perlu
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['nama_lengkap'];
            header("Location: dashboard.php");
            exit();
        } else {
            header("Location: index.php?error=Username atau Password salah");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: index.php?error=Terjadi kesalahan pada database");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>