<?php 
require 'template_header.php'; 
$stmt = $db->prepare("SELECT * FROM data_orangtua WHERE calon_siswa_id = ?");
$stmt->execute([$siswa_id]);
$ortu = $stmt->fetch();
?>

<h1>Misi 2: Isi Data Orang Tua</h1>
<div class="content-box">
    <form action="orangtua_process.php" method="POST">
        <div class="form-group">
            <label for="nama_ayah">Nama Ayah</label>
            <input type="text" name="nama_ayah" value="<?php echo htmlspecialchars($ortu['nama_ayah'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="pekerjaan_ayah">Pekerjaan Ayah</label>
            <input type="text" name="pekerjaan_ayah" value="<?php echo htmlspecialchars($ortu['pekerjaan_ayah'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="nama_ibu">Nama Ibu</label>
            <input type="text" name="nama_ibu" value="<?php echo htmlspecialchars($ortu['nama_ibu'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="pekerjaan_ibu">Pekerjaan Ibu</label>
            <input type="text" name="pekerjaan_ibu" value="<?php echo htmlspecialchars($ortu['pekerjaan_ibu'] ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="no_hp_orangtua">No. HP Orang Tua/Wali</label>
            <input type="text" name="no_hp_orangtua" value="<?php echo htmlspecialchars($ortu['no_hp_orangtua'] ?? ''); ?>" required>
        </div>
        <button type="submit" class="btn-submit">Simpan Data Orang Tua</button>
    </form>
</div>

<?php require 'template_footer.php'; ?>
