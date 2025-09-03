<?php
session_start();
if (!isset($_SESSION['siswa_id'])) { exit(); }
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['siswa_id'];
    $pilihan1 = $_POST['pilihan1'];
    $pilihan2 = $_POST['pilihan2'];

    if ($pilihan1 == $pilihan2) {
        header("Location: jurusan.php?error=Pilihan 1 dan 2 tidak boleh sama");
        exit();
    }

    // Hapus pilihan lama, lalu insert yang baru
    $db->prepare("DELETE FROM pilihan_jurusan_siswa WHERE calon_siswa_id = ?")->execute([$id]);
    
    $stmt = $db->prepare("INSERT INTO pilihan_jurusan_siswa (calon_siswa_id, jurusan_id, urutan_pilihan) VALUES (?, ?, ?)");
    $stmt->execute([$id, $pilihan1, 1]);
    $stmt->execute([$id, $pilihan2, 2]);

    header("Location: dokumen.php");
}
?>
