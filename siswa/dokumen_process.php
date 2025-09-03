<?php
session_start();
if (!isset($_SESSION['siswa_id'])) { exit(); }
require '../config/koneksi.php';

$id = $_SESSION['siswa_id'];
$upload_dir = '../uploads/';

function upload_file($file_key, $siswa_id, $jenis_dokumen, $db, $upload_dir) {
    if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] == 0) {
        $file = $_FILES[$file_key];
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $jenis_dokumen . '_' . $siswa_id . '_' . time() . '.' . $ext;
        
        // Hapus file lama jika ada
        $stmt = $db->prepare("SELECT path_file FROM dokumen_siswa WHERE calon_siswa_id = ? AND jenis_dokumen = ?");
        $stmt->execute([$siswa_id, $jenis_dokumen]);
        if ($old_file = $stmt->fetchColumn()) {
            if(file_exists($upload_dir . $old_file)) unlink($upload_dir . $old_file);
            $db->prepare("DELETE FROM dokumen_siswa WHERE calon_siswa_id = ? AND jenis_dokumen = ?")->execute([$siswa_id, $jenis_dokumen]);
        }

        // Pindahkan file baru dan insert record
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $stmt = $db->prepare("INSERT INTO dokumen_siswa (calon_siswa_id, jenis_dokumen, path_file) VALUES (?, ?, ?)");
            $stmt->execute([$siswa_id, $jenis_dokumen, $filename]);
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    upload_file('ijazah_smp', $id, 'ijazah_smp', $db, $upload_dir);
    upload_file('kartu_keluarga', $id, 'kartu_keluarga', $db, $upload_dir);
    upload_file('foto_siswa', $id, 'foto_siswa', $db, $upload_dir);

    header("Location: index.php?success=Dokumen berhasil diupload");
}
?>
