<?php
require_once "db.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff0f5;
            color: #333;
            text-align: center;
        }
        h2 {
            color: #e75480;
        }
        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background: #fff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #f8b4c0;
        }
        tr:hover {
            background-color: #ffe4ea;
        }
        img {
            border-radius: 8px;
        }
        .btn-tambah {
            display: inline-block;
            background-color: #e75480;
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-tambah:hover {
            background-color: #c7446a;
        }
        .btn-edit, .btn-delete {
            text-decoration: none;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }
        .btn-edit {
            background-color: #1e90ff;
        }
        .btn-edit:hover {
            background-color: #0073e6;
        }
        .btn-delete {
            background-color: #ff4c4c;
        }
        .btn-delete:hover {
            background-color: #e60000;
        }
    </style>
</head>
<body>
    <h2>📚 Daftar Buku</h2>

    <a href="product_form.php" class="btn-tambah">+ Tambah Buku</a><br><br>

    <?php
    $sql = "SELECT * FROM buku";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table>";
        echo "<tr>
                <th>ID</th>
                <th>Nama Buku</th>
                <th>Pengarang</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
              </tr>";

        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".htmlspecialchars($row['nama_buku'])."</td>
                    <td>".htmlspecialchars($row['pengarang'])."</td>
                    <td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>
                    <td>";
            
            if (!empty($row['gambar'])) {
                echo "<img src='uploads/".$row['gambar']."' width='100'>";
            } else {
                echo "Tidak ada gambar";
            }

            echo "</td>
                    <td>
                        <a href='edit_product_form.php?id=".$row['id']."' class='btn-edit'>Edit</a>
                        <a href='delete_product.php?id=".$row['id']."' class='btn-delete' onclick='return confirm(\"Yakin ingin menghapus?\")'>Delete</a>
                    </td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center;'>Tidak ada data buku.</p>";
    }

    $conn->close();
    ?>
</body>
</html>
