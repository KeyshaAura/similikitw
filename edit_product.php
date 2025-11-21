<?php
require_once 'db.php';

$id = $_POST['id'] ?? $_GET['id'] ?? 0;
$nama_buku  = $_POST['nama_buku'] ?? '';
$pengarang  = $_POST['pengarang'] ?? '';
$harga      = $_POST['harga'] ?? '';
$gambar_file = $_FILES['gambar']['name'] ?? '';
$gambar_tmp  = $_FILES['gambar']['tmp_name'] ?? '';

$sql = "SELECT gambar FROM buku WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$old_gambar = $row['gambar'] ?? '';
$stmt->close();

$gambar = $old_gambar;

if (!empty($gambar_file)) {
    move_uploaded_file($gambar_tmp, 'uploads/' . $gambar_file);
    $gambar = $gambar_file;
    if (!empty($old_gambar) && file_exists('uploads/'.$old_gambar)) {
        unlink('uploads/'.$old_gambar);
    }
}

$sql = "UPDATE buku SET nama_buku=?, pengarang=?, harga=?, gambar=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssisi", $nama_buku, $pengarang, $harga, $gambar, $id);

if ($stmt->execute()) {
    echo "<script>alert('Buku berhasil diperbarui!');location.href='list_product.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>