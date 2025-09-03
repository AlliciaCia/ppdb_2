<?php
session_start();
// Cek jika admin belum login, redirect ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}
require '../config/koneksi.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title : 'Admin Dashboard'; ?></title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #FFF5F6; margin: 0; }
        .sidebar { width: 250px; background-color: #E7AAB4; color: white; position: fixed; height: 100%; padding-top: 20px; overflow-y: auto; }
        .sidebar h2 { text-align: center; }
        .sidebar ul { list-style-type: none; padding: 0; }
        .sidebar ul li { padding: 15px 20px; border-bottom: 1px solid #FBC4AB; }
        .sidebar ul li a { color: white; text-decoration: none; display: block; }
        .sidebar ul li.active, .sidebar ul li:hover { background-color: #D98B9A; }
        .main-content { margin-left: 250px; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #E7AAB4; padding-bottom: 10px; margin-bottom: 20px;}
        .header h1 { margin: 0; }
        .header .logout a { text-decoration: none; background-color: #F08080; color: white; padding: 10px 15px; border-radius: 5px; }
        
        /* Card Styles */
        .stat-cards { display: flex; gap: 20px; margin-top: 20px; }
        .card { background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); flex-grow: 1; text-align: center; }
        .card h3 { margin: 0; color: #555; }
        .card p { font-size: 2.5em; font-weight: bold; margin: 10px 0 0 0; color: #D98B9A; }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table th, table td { padding: 12px 15px; border: 1px solid #ddd; text-align: left; }
        table th { background-color: #D98B9A; color: white; }
        table th a { text-decoration: none; color: white; }
        table th a:hover { text-decoration: underline; }

        /* Sort Buttons */
        .sort-buttons {
            margin-top: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }
        .sort-buttons span {
            font-weight: bold;
            margin-right: 15px;
            font-size: 15px;
        }
        .sort-buttons a {
            text-decoration: none;
            background-color: #E7AAB4;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin-right: 10px;
            font-size: 14px;
            border: 1px solid #D98B9A;
        }
        .sort-buttons a:hover {
            background-color: #D98B9A;
            border: 1px solid #D98B9A;
        }
        table tr:nth-child(even) { background-color: #FEF8F9; }
        table tr:hover { background-color: #FCE4E8; }
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .action-links a { margin-right: 10px; text-decoration: none; padding: 5px 10px; border-radius: 4px; color: white; }
        .action-links a.detail { background-color: #5D9CEC; }
        .action-links a.edit { background-color: #FFCE54; }
        .action-links a.delete { background-color: #ED5565; }

        /* Form Styles */
        .form-container { background-color: #fff; padding: 20px; border-radius: 8px; margin-top: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .form-group button { background-color: #D98B9A; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; }
        .form-group button:hover { background-color: #C87A8A; }

        .form-actions { margin-top: 20px; }
        .form-actions button, .form-actions a {
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 15px;
            border: none;
        }
        .form-actions a {
            display: inline-block;
            background-color: #8c8c8c;
        }
        .form-actions a:hover {
            background-color: #737373;
        }


    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin PPDB</h2>
        <ul>
            <li class="<?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>"><a href="dashboard.php">Dashboard</a></li>
            <li class="<?php echo ($currentPage == 'pendaftar.php' || $currentPage == 'verifikasi.php') ? 'active' : ''; ?>"><a href="pendaftar.php">Manajemen Pendaftar</a></li>
            <li class="<?php echo ($currentPage == 'jurusan.php' || $currentPage == 'jurusan_edit.php') ? 'active' : ''; ?>"><a href="jurusan.php">Manajemen Jurusan</a></li>
            <li><a href="logout.php" onclick="return confirm('Anda yakin ingin logout?');">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
