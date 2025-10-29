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

// Hapus data admin berdasarkan ID
$id = $_GET['id'];
$query = "DELETE FROM admin WHERE id = $id";

if ($conn->query($query)) {
    echo "<script>alert('Data berhasil dihapus!'); window.location.href = 'Admin.php';</script>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
