<?php
session_start();
require '../config/koneksi.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

// Logika untuk POST (Create & Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];

    if ($action == 'create') {
        $nama_jurusan = trim($_POST['nama_jurusan']);
        $kuota = filter_input(INPUT_POST, 'kuota', FILTER_VALIDATE_INT);

        if (!empty($nama_jurusan) && $kuota !== false) {
            $stmt = $db->prepare("INSERT INTO jurusan (nama_jurusan, kuota) VALUES (?, ?)");
            $stmt->execute([$nama_jurusan, $kuota]);
        }
    } elseif ($action == 'update') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $nama_jurusan = trim($_POST['nama_jurusan']);
        $kuota = filter_input(INPUT_POST, 'kuota', FILTER_VALIDATE_INT);

        if ($id && !empty($nama_jurusan) && $kuota !== false) {
            $stmt = $db->prepare("UPDATE jurusan SET nama_jurusan = ?, kuota = ? WHERE id = ?");
            $stmt->execute([$nama_jurusan, $kuota, $id]);
        }
    }
}

// Logika untuk GET (Delete)
if ($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['action']) && $_GET['action'] == 'delete') {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $db->prepare("DELETE FROM jurusan WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: jurusan.php");
exit();
?>
