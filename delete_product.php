<?php
require_once "db.php";

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = intval($_GET['id']);
var_dump($id);die;

$stmt = $conn->prepare("DELETE FROM buku WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: list_product.php?status=deleted");
    exit;
} else {
    echo "Gagal hapus: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>