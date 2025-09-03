<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

require '../config/koneksi.php';

// Validasi ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: pendaftar.php");
    exit();
}
$id = $_GET['id'];

// Mengambil semua data siswa terkait
try {
    // Data utama siswa
    $stmt_siswa = $db->prepare("SELECT * FROM calon_siswa WHERE id = ?");
    $stmt_siswa->execute([$id]);
    $siswa = $stmt_siswa->fetch(PDO::FETCH_ASSOC);

    if (!$siswa) {
        header("Location: pendaftar.php");
        exit();
    }

    // Data orang tua
    $stmt_ortu = $db->prepare("SELECT * FROM data_orangtua WHERE calon_siswa_id = ?");
    $stmt_ortu->execute([$id]);
    $ortu = $stmt_ortu->fetch(PDO::FETCH_ASSOC);

    // Data dokumen
    $stmt_dokumen = $db->prepare("SELECT * FROM dokumen_siswa WHERE calon_siswa_id = ?");
    $stmt_dokumen->execute([$id]);
    $dokumen = $stmt_dokumen->fetchAll(PDO::FETCH_ASSOC);

    // Data pilihan jurusan
    $stmt_jurusan = $db->prepare("SELECT j.nama_jurusan, pjs.urutan_pilihan FROM pilihan_jurusan_siswa pjs JOIN jurusan j ON pjs.jurusan_id = j.id WHERE pjs.calon_siswa_id = ? ORDER BY pjs.urutan_pilihan");
    $stmt_jurusan->execute([$id]);
    $pilihan_jurusan = $stmt_jurusan->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail & Verifikasi Pendaftar</title>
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
        .content-box h3 { border-bottom: 2px solid #f4f4f4; padding-bottom: 10px; margin-top: 0; }
        .data-grid { display: grid; grid-template-columns: 180px 1fr; gap: 10px; }
        .data-grid dt { font-weight: bold; color: #555; }
        .data-grid dd { margin: 0; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-submit { background-color: #E7AAB4; color: white; padding: 12px 20px; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        .btn-submit:hover { background-color: #D98B9A; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Admin PPDB</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li class="active"><a href="pendaftar.php">Manajemen Pendaftar</a></li>
            <li><a href="jurusan.php">Manajemen Jurusan</a></li>
            <li><a href="logout.php" onclick="return confirm('Anda yakin?');">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <h1>Detail Pendaftar: <?php echo htmlspecialchars($siswa['nama_lengkap']); ?></h1>

        <div class="content-box">
            <h3>Data Calon Siswa</h3>
            <dl class="data-grid">
                <dt>ID Pendaftar</dt><dd>: <?php echo htmlspecialchars($siswa['id']); ?></dd>
                <dt>Email</dt><dd>: <?php echo htmlspecialchars($siswa['email']); ?></dd>
                <dt>Alamat</dt><dd>: <?php echo htmlspecialchars($siswa['alamat']); ?></dd>
                <dt>Tempat, Tgl Lahir</dt><dd>: <?php echo htmlspecialchars($siswa['tempat_lahir'] . ', ' . date('d M Y', strtotime($siswa['tanggal_lahir']))); ?></dd>
                <dt>Asal Sekolah</dt><dd>: <?php echo htmlspecialchars($siswa['asal_sekolah']); ?></dd>
            </dl>
        </div>

        <div class="content-box">
            <h3>Dokumen Terlampir</h3>
            <ul>
                <?php foreach ($dokumen as $doc): ?>
                    <li><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $doc['jenis_dokumen']))); ?>: 
                        <a href="../uploads/<?php echo htmlspecialchars($doc['path_file']); ?>" target="_blank">Lihat Dokumen</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="content-box">
            <h3>Aksi Verifikasi</h3>
            <form action="verifikasi_process.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $siswa['id']; ?>">
                <div class="form-group">
                    <label for="status_verifikasi">Ubah Status Verifikasi</label>
                    <select name="status_verifikasi" id="status_verifikasi">
                        <option value="menunggu" <?php echo ($siswa['status_verifikasi'] == 'menunggu') ? 'selected' : ''; ?>>Menunggu</option>
                        <option value="diverifikasi" <?php echo ($siswa['status_verifikasi'] == 'diverifikasi') ? 'selected' : ''; ?>>Diverifikasi</option>
                        <option value="ditolak" <?php echo ($siswa['status_verifikasi'] == 'ditolak') ? 'selected' : ''; ?>>Ditolak</option>
                        <option value="revisi" <?php echo ($siswa['status_verifikasi'] == 'revisi') ? 'selected' : ''; ?>>Minta Revisi</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="catatan_revisi">Catatan (untuk revisi atau penolakan)</label>
                    <textarea name="catatan_revisi" id="catatan_revisi" rows="4"><?php echo htmlspecialchars($siswa['catatan_revisi']); ?></textarea>
                </div>
                <button type="submit" class="btn-submit">Simpan Perubahan</button>
            </form>
        </div>

    </div>

</body>
</html>
