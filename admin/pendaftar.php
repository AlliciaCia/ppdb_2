<?php
$title = 'Manajemen Pendaftar';
require 'template_header.php';

// Logic to fetch pendaftar
try {
    $stmt = $db->query("SELECT id, nama_lengkap, asal_sekolah, status_verifikasi FROM calon_siswa ORDER BY tanggal_daftar DESC");
    $pendaftar = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<div class="header">
    <h1>Manajemen Pendaftar</h1>
</div>

<table>
    <thead>
        <tr>
            <th>Nama Lengkap</th>
            <th>Asal Sekolah</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($pendaftar)): ?>
            <tr>
                <td colspan="4" style="text-align:center;">Belum ada pendaftar.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($pendaftar as $siswa): ?>
                <tr>
                    <td><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($siswa['asal_sekolah']); ?></td>
                    <td><?php echo htmlspecialchars($siswa['status_verifikasi']); ?></td>
                    <td class="action-links">
                        <a href="verifikasi.php?id=<?php echo $siswa['id']; ?>" class="detail">Detail/Verifikasi</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require 'template_footer.php'; ?>