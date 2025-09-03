<?php 
require 'template_header.php'; 
$stmt = $db->prepare("SELECT jenis_dokumen, path_file FROM dokumen_siswa WHERE calon_siswa_id = ?");
$stmt->execute([$siswa_id]);
$docs = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
?>

<h1>Misi 4: Upload Dokumen</h1>
<div class="content-box">
    <p>Upload dokumen yang diperlukan dalam format .jpg, .png, atau .pdf (maks 2MB).</p>
    <form action="dokumen_process.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label for="ijazah_smp">Scan Ijazah SMP/Sederajat</label>
            <input type="file" name="ijazah_smp" id="ijazah_smp">
            <?php if(isset($docs['ijazah_smp'])) echo '<p>&#9989; Sudah diupload: <a href="../uploads/'.$docs['ijazah_smp'].'" target="_blank">Lihat</a></p>'; ?>
        </div>
        <div class="form-group">
            <label for="kartu_keluarga">Scan Kartu Keluarga</label>
            <input type="file" name="kartu_keluarga" id="kartu_keluarga">
            <?php if(isset($docs['kartu_keluarga'])) echo '<p>&#9989; Sudah diupload: <a href="../uploads/'.$docs['kartu_keluarga'].'" target="_blank">Lihat</a></p>'; ?>
        </div>
        <div class="form-group">
            <label for="foto_siswa">Pas Foto 3x4</label>
            <input type="file" name="foto_siswa" id="foto_siswa">
            <?php if(isset($docs['foto_siswa'])) echo '<p>&#9989; Sudah diupload: <a href="../uploads/'.$docs['foto_siswa'].'" target="_blank">Lihat</a></p>'; ?>
        </div>
        <button type="submit" class="btn-submit">Upload Dokumen</button>
    </form>
</div>

<?php require 'template_footer.php'; ?>
