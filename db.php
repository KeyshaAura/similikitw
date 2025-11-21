<?php
$host = 'localhost';
$db = 'latihanphp';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);

// jika koneksi gagal muncul pesan error
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}