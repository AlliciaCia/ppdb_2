<?php
require '../config/koneksi.php';

try {
    $new_name = 'Cidudu Bulat';
    $username = 'AlliciaCIA';

    $sql = "UPDATE admins SET nama_lengkap = ? WHERE username = ?";
    $stmt = $db->prepare($sql);
    
    if ($stmt->execute([$new_name, $username])) {
        $count = $stmt->rowCount();
        if ($count > 0) {
            echo "<h1>Update Nama Berhasil!</h1>";
            echo "Nama lengkap telah diubah menjadi <strong>" . htmlspecialchars($new_name) . "</strong>.<br>";
            echo "Silakan <a href='logout.php'>logout</a> lalu login kembali untuk melihat perubahan nama di sesi Anda.";
        } else {
            echo "<h1>Update Gagal</h1>";
            echo "User dengan username '" . htmlspecialchars($username) . "' tidak ditemukan.";
        }
    } else {
        echo "<h1>Error</h1>";
        echo "Gagal menjalankan perintah update.";
    }
    echo "<hr>Mohon konfirmasi jika sudah, agar file ini bisa saya hapus.";

} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>