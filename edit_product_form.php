<?php
require_once 'db.php';
$getbuku_id = $_GET['id'] ?? 0;

$sql = "SELECT * FROM buku WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $getbuku_id);
$stmt->execute();
$result = $stmt->get_result();
$buku = $result->fetch_assoc();
$stmt->close();

if (!$buku) {
    die("Buku tidak ditemukan!");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Form Edit Buku</h2>
        <form action="edit_product.php?id=<?= $getbuku_id ?>" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $buku['id'] ?>">

            <div class="form-group">
                <label for="nama_buku">Nama Buku</label>
                <input type="text" id="nama_buku" name="nama_buku" value="<?= htmlspecialchars($buku['nama_buku']) ?>" required>
            </div>

            <div class="form-group">
                <label for="pengarang">Pengarang buku</label>
                <input type="text" id="pengarang" name="pengarang" value="<?= htmlspecialchars($buku['pengarang']) ?>" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga</label>
                <input type="number" id="harga" name="harga" value="<?= $buku['harga'] ?>" required>
            </div>

            <div class="form-group">
                <label for="gambar">Gambar (upload baru jika ingin ganti)</label>
                <input type="file" id="gambar" name="gambar" accept="image/*">
                <?php if (!empty($buku['gambar'])): ?>
                    <p>Gambar saat ini:</p>
                    <img src="uploads/<?= $buku['gambar'] ?>" width="100">
                <?php endif; ?>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-green">Update</button>
                <a href="list_product.php" class="btn btn-red">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>