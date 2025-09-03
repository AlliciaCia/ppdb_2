<?php 
require 'template_header.php'; 
$jurusan_list = $db->query("SELECT * FROM jurusan ORDER BY nama_jurusan")->fetchAll(PDO::FETCH_ASSOC);
$pilihan_siswa = $db->prepare("SELECT jurusan_id FROM pilihan_jurusan_siswa WHERE calon_siswa_id = ? ORDER BY urutan_pilihan");
$pilihan_siswa->execute([$siswa_id]);
$pilihan = $pilihan_siswa->fetchAll(PDO::FETCH_COLUMN, 0);
?>

<h1>Misi 3: Pilih Jurusan</h1>
<div class="content-box">
    <form action="jurusan_process.php" method="POST">
        <p>Silakan pilih 2 jurusan sesuai prioritas.</p>
        <div class="form-group">
            <label for="pilihan1">Pilihan Jurusan ke-1</label>
            <select name="pilihan1" id="pilihan1" required>
                <option value="">-- Pilih Jurusan --</option>
                <?php foreach ($jurusan_list as $j): ?>
                <option value="<?php echo $j['id']; ?>" <?php echo (isset($pilihan[0]) && $pilihan[0] == $j['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="pilihan2">Pilihan Jurusan ke-2</label>
            <select name="pilihan2" id="pilihan2" required>
                <option value="">-- Pilih Jurusan --</option>
                <?php foreach ($jurusan_list as $j): ?>
                <option value="<?php echo $j['id']; ?>" <?php echo (isset($pilihan[1]) && $pilihan[1] == $j['id']) ? 'selected' : ''; ?>><?php echo htmlspecialchars($j['nama_jurusan']); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn-submit">Simpan Pilihan Jurusan</button>
    </form>
</div>

<?php require 'template_footer.php'; ?>
