<?php
include 'db.php';

try {
    $nama = $_POST['nama'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';

    if(!$nama || !$kategori || !$harga) {
        throw new Exception("Data tidak lengkap");
    }

    // Upload gambar jika ada
    $gambar = '';
    if (!empty($_FILES['gambar']['name'])) {
        $target_dir = "img/";
        $gambar = basename($_FILES["gambar"]["name"]);
        if(!move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_dir . $gambar)) {
            throw new Exception("Upload gambar gagal");
        }
    }

    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO menu (nama, kategori, harga, keterangan, gambar, created_at) 
                           VALUES (:nama, :kategori, :harga, :keterangan, :gambar, NOW())");
    $stmt->execute([
        ':nama' => $nama,
        ':kategori' => $kategori,
        ':harga' => $harga,
        ':keterangan' => $keterangan,
        ':gambar' => $gambar
    ]);

    header("Location: form.php?success=1");
} catch(Exception $e) {
    header("Location: form.php?error=1");
}
exit;
