<?php
session_start();
if (!isset($_SESSION['siswa_id'])) { exit(); }
require '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_SESSION['siswa_id'];
    extract($_POST);

    // Cek apakah data sudah ada (untuk menentukan INSERT atau UPDATE)
    $stmt = $db->prepare("SELECT id FROM data_orangtua WHERE calon_siswa_id = ?");
    $stmt->execute([$id]);
    $exists = $stmt->fetch();

    if ($exists) {
        $stmt = $db->prepare("UPDATE data_orangtua SET nama_ayah=?, pekerjaan_ayah=?, nama_ibu=?, pekerjaan_ibu=?, no_hp_orangtua=? WHERE calon_siswa_id=?");
        $stmt->execute([$nama_ayah, $pekerjaan_ayah, $nama_ibu, $pekerjaan_ibu, $no_hp_orangtua, $id]);
    } else {
        $stmt = $db->prepare("INSERT INTO data_orangtua (calon_siswa_id, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_hp_orangtua) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$id, $nama_ayah, $pekerjaan_ayah, $nama_ibu, $pekerjaan_ibu, $no_hp_orangtua]);
    }

    header("Location: jurusan.php");
}
?>
