<?php
$title = 'Admin Dashboard';
require 'template_header.php';

// Mengambil data statistik
try {
    $total_pendaftar = $db->query("SELECT count(*) FROM calon_siswa")->fetchColumn();
    $menunggu_verifikasi = $db->query("SELECT count(*) FROM calon_siswa WHERE status_verifikasi = 'menunggu'")->fetchColumn();
    $diverifikasi = $db->query("SELECT count(*) FROM calon_siswa WHERE status_verifikasi = 'diverifikasi'")->fetchColumn();
    $ditolak = $db->query("SELECT count(*) FROM calon_siswa WHERE status_verifikasi = 'ditolak'")->fetchColumn();
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<div class="header">
    <h1>Dashboard</h1>
    <div class="logout">
        <a href="logout.php" onclick="return confirm('Anda yakin?');">Logout</a>
    </div>
</div>

<div class="stat-cards">
    <div class="card">
        <h3>Total Pendaftar</h3>
        <p><?php echo $total_pendaftar; ?></p>
    </div>
    <div class="card">
        <h3>Menunggu Verifikasi</h3>
        <p><?php echo $menunggu_verifikasi; ?></p>
    </div>
    <div class="card">
        <h3>Telah Diverifikasi</h3>
        <p><?php echo $diverifikasi; ?></p>
    </div>
    <div class="card">
        <h3>Ditolak</h3>
        <p><?php echo $ditolak; ?></p>
    </div>
</div>

<div style="margin-top: 40px; padding: 20px; background: #fff; border-radius: 8px;">
    <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>!</h2>
    <p>Gunakan menu di samping untuk mengelola data pendaftaran siswa baru.</p>
</div>

<?php require 'template_footer.php'; ?>