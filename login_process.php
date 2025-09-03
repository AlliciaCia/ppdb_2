<?php
session_start();
require 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        header("Location: login.php?error=Email dan Password tidak boleh kosong");
        exit();
    }

    try {
        $stmt = $db->prepare("SELECT * FROM calon_siswa WHERE email = ?");
        $stmt->execute([$email]);
        $siswa = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($siswa && password_verify($password, $siswa['password'])) {
            // Password cocok, buat session
            $_SESSION['siswa_id'] = $siswa['id'];
            $_SESSION['siswa_nama'] = $siswa['nama_lengkap'];
            header("Location: siswa/index.php"); // Arahkan ke dashboard siswa
            exit();
        } else {
            header("Location: login.php?error=Email atau Password salah");
            exit();
        }
    } catch (PDOException $e) {
        header("Location: login.php?error=Terjadi kesalahan pada database");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>