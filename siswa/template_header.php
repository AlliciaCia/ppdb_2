<?php
session_start();
if (!isset($_SESSION['siswa_id'])) {
    header("Location: ../login.php");
    exit();
}
require '../config/koneksi.php';

// Ambil data progress siswa
$siswa_id = $_SESSION['siswa_id'];
$stmt = $db->prepare("SELECT * FROM calon_siswa WHERE id = ?");
$stmt->execute([$siswa_id]);
$siswa = $stmt->fetch();

// Cek kelengkapan data
$progress = [
    'biodata' => !empty($siswa['alamat']) && !empty($siswa['tanggal_lahir']),
    'orangtua' => $db->query("SELECT count(*) FROM data_orangtua WHERE calon_siswa_id = $siswa_id")->fetchColumn() > 0,
    'jurusan' => $db->query("SELECT count(*) FROM pilihan_jurusan_siswa WHERE calon_siswa_id = $siswa_id")->fetchColumn() > 0,
    'dokumen' => $db->query("SELECT count(*) FROM dokumen_siswa WHERE calon_siswa_id = $siswa_id")->fetchColumn() >= 3, // Asumsi 3 dokumen wajib
];
$total_progress = (int)array_sum($progress) / count($progress) * 100;

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #FFF5F6; margin: 0; }
        .sidebar { width: 250px; background-color: #E7AAB4; color: white; position: fixed; height: 100%; padding-top: 20px; }
        .sidebar h2 { text-align: center; }
        .sidebar ul { list-style-type: none; padding: 0; }
        .sidebar ul li { padding: 15px 20px; border-bottom: 1px solid #FBC4AB; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; }
        .sidebar ul li.active, .sidebar ul li:hover { background-color: #D98B9A; }
        .main-content { margin-left: 250px; padding: 20px; }
        .content-box { background-color: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #E7AAB4; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-submit:hover { background-color: #D98B9A; }

        /* Progress Bar Steps */
        .progress-container {
            padding: 20px 0;
        }
        .progress-steps {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 10px;
        }
        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 4px;
            width: 100%;
            background-color: #e9ecef;
            z-index: 1;
        }
        .progress-line {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 4px;
            background-color: #D98B9A;
            z-index: 2;
            transition: width 0.4s ease;
        }
        .step {
            position: relative;
            z-index: 3;
            text-align: center;
            width: 100px; /* Memberi lebar agar teks tidak turun */
        }
        .step-circle {
            width: 40px;
            height: 40px;
            background-color: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            color: #6c757d;
            font-weight: bold;
            border: 4px solid #e9ecef;
            transition: all 0.4s ease;
        }
        .step.completed .step-circle {
            background-color: #D98B9A;
            border-color: #D98B9A;
            color: white;
        }
        .step.completed .step-circle::before {
            content: '\2713'; /* Checkmark */
            font-size: 20px;
        }
        .step p {
            font-size: 12px;
            margin-top: 8px;
            color: #6c757d;
        }
        .step.completed p {
            font-weight: bold;
            color: #343a40;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2>PPDB Online</h2>
        <ul>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>"><a href="index.php">Dashboard</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'biodata.php' ? 'active' : ''; ?>"><a href="biodata.php">Misi 1: Biodata</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'orangtua.php' ? 'active' : ''; ?>"><a href="orangtua.php">Misi 2: Data Orang Tua</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'jurusan.php' ? 'active' : ''; ?>"><a href="jurusan.php">Misi 3: Pilih Jurusan</a></li>
            <li class="<?php echo basename($_SERVER['PHP_SELF']) == 'dokumen.php' ? 'active' : ''; ?>"><a href="dokumen.php">Misi 4: Upload Dokumen</a></li>
            <li><a href="logout.php" onclick="return confirm('Anda yakin ingin logout?');">Logout</a></li>
        </ul>
    </div>
    <div class="main-content">
