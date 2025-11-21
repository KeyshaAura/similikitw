<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_buku  = $_POST['nama_buku'] ?? '';
    $pengarang  = $_POST['pengarang'] ?? '';
    $harga      = $_POST['harga'] ?? '';
    $gambar     = null;

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFile = $targetDir . $fileName;

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
        $gambar = $fileName; 
    }
}

    if (!empty($nama_buku) && !empty($pengarang) && !empty($harga)) {
        $sql = "INSERT INTO buku (nama_buku, pengarang, harga, gambar) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssis", $nama_buku, $pengarang, $harga, $gambar);

        if ($stmt->execute()) {
            echo "<script>
                alert('Buku berhasil ditambahkan!');
                location.href = 'list_product.php';
            </script>";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "⚠ Data tidak lengkap, pastikan semua form diisi!";
    }
} else {
    echo "Form tidak dikirim dengan benar!";
}

$conn->close();
?>