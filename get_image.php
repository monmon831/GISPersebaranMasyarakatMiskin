<?php
// Koneksi ke database
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'wsig';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Periksa apakah ID sudah diberikan
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT foto_rumah FROM persebaran WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($foto_rumah);
    $stmt->fetch();

    if ($foto_rumah) {
        // Header untuk jenis konten gambar
        header("Content-Type: image/jpeg");
        echo $foto_rumah;
    } else {
        echo "Gambar tidak ditemukan.";
    }
    $stmt->close();
} else {
    echo "ID tidak diberikan.";
}
