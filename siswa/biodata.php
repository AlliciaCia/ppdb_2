<?php require 'template_header.php'; ?>

<h1>Misi 1: Lengkapi Biodata</h1>
<div class="content-box">
    <form action="biodata_process.php" method="POST">
        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>" disabled>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($siswa['email']); ?>" disabled>
        </div>
        <div class="form-group">
            <label for="alamat">Alamat Lengkap</label>
            <textarea name="alamat" id="alamat" rows="3" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
        </div>
        <div class="form-group">
            <label for="tempat_lahir">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" id="tempat_lahir" value="<?php echo htmlspecialchars($siswa['tempat_lahir']); ?>" required>
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?php echo htmlspecialchars($siswa['tanggal_lahir']); ?>" required>
        </div>
        <div class="form-group">
            <label for="asal_sekolah">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" id="asal_sekolah" value="<?php echo htmlspecialchars($siswa['asal_sekolah']); ?>" required>
        </div>
        <button type="submit" class="btn-submit">Simpan Biodata</button>
    </form>
</div>

<?php require 'template_footer.php'; ?>
