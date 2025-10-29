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

// Fungsi untuk menghapus data
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $query = "SELECT foto_rumah FROM persebaran WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($fotoRumah);
    $stmt->fetch();
    $stmt->close();

    // Hapus file foto jika ada
    if ($fotoRumah && file_exists("uploads/" . $fotoRumah)) {
        unlink("uploads/" . $fotoRumah);
    }

    // Hapus data dari database
    $deleteQuery = "DELETE FROM persebaran WHERE id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param('i', $id);
    if ($deleteStmt->execute()) {
        echo '<script>alert("Data berhasil dihapus!"); window.location="persebaran.php";</script>';
    } else {
        echo '<script>alert("Gagal menghapus data.");</script>';
    }
    $deleteStmt->close();
}

// Pagination
$limit = 6;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$totalQuery = "SELECT COUNT(*) AS total FROM persebaran";
$totalResult = $conn->query($totalQuery);
$totalData = $totalResult->fetch_assoc()['total'];
$totalPages = ceil($totalData / $limit);

// Ambil data dari tabel persebaran
$sql = "SELECT * FROM persebaran LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Geografis</title>
    <link rel="stylesheet" href="layout/style.css">
</head>
<body>
<style>
/* General Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    display: flex;
    min-height: 100vh;
    background-color: #f4f4f4;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background: linear-gradient(to bottom, #6a82fb, #3b60e4);
    color: white;
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 20px 0;
}

.sidebar .profile img {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid #fff;
    object-fit: cover;
    margin-bottom: 10px;
}

.sidebar nav ul {
    list-style: none;
    width: 100%;
}

.sidebar nav li {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.sidebar nav li:hover,
.sidebar nav li.active {
    background-color: #ff5e62;
}

.sidebar nav li img {
    margin-right: 10px;
    width: 20px;
    height: 20px;
}

/* Content Area */
.content {
    flex: 1;
    padding: 20px;
    display: flex;
    flex-direction: column;
}

header {
    text-align: center;
    margin-bottom: 20px;
    background-color: #6a82fb;
    color: white;
    padding: 15px;
    border-radius: 8px;
}

header h1 {
    font-size: 1.5rem;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
}

th, td {
    padding: 8px;
    text-align: left;
}

th {
    background-color: #f4f4f4;
}

.pagination {
    margin-top: 10px;
    text-align: center;
}
.pagination a {
    margin: 0 5px;
    padding: 5px 10px;
    background-color: #6a82fb;
    color: white;
    text-decoration: none;
    border-radius: 3px;
}
.pagination a.active {
    background-color: #ff5e62;
}

.action-buttons button {
    padding: 5px 10px;
    margin: 2px;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.edit-btn {
    background-color: #28a745;
    color: white;
}

.edit-btn:hover {
    background-color: #218838;
}

.delete-btn {
    background-color: #dc3545;
    color: white;
}

.delete-btn:hover {
    background-color: #c82333;
}
</style>

<div class="sidebar">
    <div class="profile">
        <img src="layout/assets/icon.png" alt="Admin Icon">
        <h3>Admin</h3>
        <p>Administrator</p>
    </div>
    <nav>
        <ul>
            <li>
                <img src="layout/assets/map_icon.png" alt="Tambah Persebaran">
                <a href="peta.php">PETA</a>
            </li>
            <li>
                <img src="layout/assets/icon.png" alt="Admin Menu">
                <a href="Admin.php">ADMIN</a>
            </li>
            <li class="active">
                <img src="layout/assets/map_icon.png" alt="Persebaran">
                <a href="persebaran.php">PERSEBARAN</a>
            </li>
            <li>
                <img src="layout/assets/map_icon.png" alt="Tambah Persebaran">
                <a href="tambahpersebaran.php">TAMBAH PERSEBARAN</a>
            </li>
        </ul>
    </nav>
</div>

<div class="content">
    <header>
        <h1>Sistem Informasi Geografis Masyarakat Miskin Di Tebing Tinggi Okura</h1>
    </header>

    <section class="table-section">
        <h2>Data Persebaran</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kepala Keluarga</th>
                    <th>Anggota Keluarga</th>
                    <th>Kelompok</th>
                    <th>Alamat</th>
                    <th>Foto Rumah</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id']; ?></td>
                            <td><?= htmlspecialchars($row['kpl_keluarga']); ?></td>
                            <td><?= htmlspecialchars($row['agt_keluarga']); ?></td>
                            <td><?= htmlspecialchars($row['kelompok']); ?></td>
                            <td><?= htmlspecialchars($row['alamat']); ?></td>
                            <td>
                                <?php if (!empty($row['foto_rumah'])): ?>
                                    <img src="get_image.php?id=<?= $row['id']; ?>" alt="Foto Rumah" width="100">
                                <?php else: ?>
                                    Tidak ada foto
                                <?php endif; ?>
                            </td>
                            <td class="action-buttons">
                                <a href="persebaran.php?delete_id=<?= $row['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                    <button class="delete-btn">Delete</button>
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Tidak ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </section>
    <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="persebaran.php?page=<?= $i; ?>" class="<?= ($i == $page) ? 'active' : ''; ?>"><?= $i; ?></a>
        <?php endfor; ?>
    </div>
</div>
</body>
</html>
<?php $conn->close(); ?>
