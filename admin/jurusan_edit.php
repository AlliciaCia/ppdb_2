<?php
$title = 'Edit Jurusan';
require 'template_header.php';

// Inisialisasi variabel
$jurusan = ['id' => '', 'nama_jurusan' => '', 'kuota' => ''];
$is_edit_mode = false;

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $is_edit_mode = true;
    $title = 'Edit Jurusan';

    // Ambil data untuk mode edit
    try {
        $stmt = $db->prepare("SELECT * FROM jurusan WHERE id = ?");
        $stmt->execute([$id]);
        $jurusan = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$jurusan) {
            echo "<p>Jurusan tidak ditemukan.</p>";
            require 'template_footer.php';
            exit();
        }
    } catch (PDOException $e) {
        die("Error: " . $e->getMessage());
    }
} else {
    $title = 'Tambah Jurusan';
}
?>

<div class="header">
    <h1><?php echo $title; ?></h1>
</div>

<div class="form-container">
    <form action="jurusan_process.php" method="POST">
        <input type="hidden" name="action" value="<?php echo $is_edit_mode ? 'update' : 'create'; ?>">
        <?php if ($is_edit_mode): ?>
            <input type="hidden" name="id" value="<?php echo $jurusan['id']; ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nama_jurusan">Nama Jurusan</label>
            <input type="text" id="nama_jurusan" name="nama_jurusan" required value="<?php echo htmlspecialchars($jurusan['nama_jurusan']); ?>">
        </div>

        <div class="form-group">
            <label for="kuota">Kuota</label>
            <input type="number" id="kuota" name="kuota" required min="0" value="<?php echo htmlspecialchars($jurusan['kuota']); ?>">
        </div>

        <div class="form-actions">
            <button type="submit"><?php echo $is_edit_mode ? 'Simpan Perubahan' : 'Tambah Jurusan'; ?></button>
            <a href="jurusan.php">Cancel</a>
        </div>
    </form>
</div>

<?php require 'template_footer.php';