<?php
$title = 'Manajemen Jurusan';
require 'template_header.php';

// --- LOGIKA PENGURUTAN ---
$sortable_columns = ['nama_jurusan', 'kuota'];
$sort_col = 'nama_jurusan';
if (isset($_GET['sort']) && in_array($_GET['sort'], $sortable_columns)) {
    $sort_col = $_GET['sort'];
}
$sort_order = 'ASC';
if (isset($_GET['order']) && in_array(strtoupper($_GET['order']), ['ASC', 'DESC'])) {
    $sort_order = strtoupper($_GET['order']);
}
// --- AKHIR LOGIKA PENGURUTAN ---

// Mengambil data dari DB dengan pengurutan dinamis
try {
    $sql = "SELECT id, nama_jurusan, kuota FROM jurusan ORDER BY {$sort_col} {$sort_order}";
    $stmt = $db->query($sql);
    $jurusan_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<div class="header">
    <h1>Manajemen Jurusan</h1>
    <a href="jurusan_edit.php" style="text-decoration: none; background-color: #28a745; color: white; padding: 10px 15px; border-radius: 5px;">Tambah Jurusan</a>
</div>

<table>
    <thead>
        <tr>
            <th>Nama Jurusan</th>
            <th style="text-align: center;">Kuota</th>
            <th style="text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($jurusan_list)): ?>
            <tr>
                <td colspan="3" style="text-align: center;">Belum ada data jurusan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($jurusan_list as $jurusan): ?>
                <tr>
                    <td><?php echo htmlspecialchars($jurusan['nama_jurusan']); ?></td>
                    <td style="text-align: center;"><?php echo htmlspecialchars($jurusan['kuota']); ?></td>
                    <td style="text-align: center;" class="action-links">
                        <a href="jurusan_edit.php?id=<?php echo $jurusan['id']; ?>" class="edit">Edit</a>
                        <a href="jurusan_process.php?action=delete&id=<?php echo $jurusan['id']; ?>" class="delete" onclick="return confirm('Anda yakin ingin menghapus jurusan ini?');">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div class="sort-buttons">
    <span>Urutkan:</span>
    <a href="?sort=kuota&order=asc">Kuota Terkecil</a>
    <a href="?sort=kuota&order=desc">Kuota Terbesar</a>
    <a href="?sort=nama_jurusan&order=asc">Nama Jurusan (A-Z)</a>
</div>

<?php require 'template_footer.php'; ?>
