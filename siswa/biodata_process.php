<?php
session_start();
if (!isset($_SESSION['siswa_id'])) { exit(); }
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['siswa_id'];
    $alamat = $_POST['alamat'];
    $tempat_lahir = $_POST['tempat_lahir'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $asal_sekolah = $_POST['asal_sekolah'];

    $stmt = $db->prepare("UPDATE calon_siswa SET alamat=?, tempat_lahir=?, tanggal_lahir=?, asal_sekolah=? WHERE id=?");
    $stmt->execute([$alamat, $tempat_lahir, $tanggal_lahir, $asal_sekolah, $id]);

    header("Location: orangtua.php"); // Lanjut ke misi berikutnya
}
?>
