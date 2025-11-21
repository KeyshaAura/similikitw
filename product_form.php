<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku</title>
</head>
<body>
    <h2>Form Tambah Buku</h2>
    <form action="insert_buku.php" method="POST" enctype="multipart/form-data">
        <label>Nama Buku</label><br>
        <input type="text" name="nama_buku" required><br><br>

        <label>Pengarang</label><br>
        <input type="text" name="pengarang" required><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" required><br><br>

        <label>Gambar</label><br>
        <input type="file" name="gambar" required><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>