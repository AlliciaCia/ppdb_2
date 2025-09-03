<?php
require 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validasi dasar
    if (empty($nama_lengkap) || empty($email) || empty($password)) {
        header("Location: register.php?error=Semua field wajib diisi");
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: register.php?error=Konfirmasi password tidak cocok");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php?error=Format email tidak valid");
        exit();
    }

    try {
        // Cek apakah email sudah terdaftar
        $stmt = $db->prepare("SELECT COUNT(*) FROM calon_siswa WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetchColumn() > 0) {
            header("Location: register.php?error=Email sudah terdaftar. Silakan gunakan email lain.");
            exit();
        }

        // Hash password untuk keamanan
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Insert data siswa baru
        $stmt = $db->prepare("INSERT INTO calon_siswa (nama_lengkap, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$nama_lengkap, $email, $hashed_password]);

        header("Location: login.php?success=Pendaftaran berhasil. Silakan login.");
        exit();

    } catch (PDOException $e) {
        header("Location: register.php?error=Terjadi kesalahan pada database: " . $e->getMessage());
        exit();
    }

} else {
    header("Location: register.php");
    exit();
}
?>