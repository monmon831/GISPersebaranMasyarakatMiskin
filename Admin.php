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

// Query untuk mengambil data admin
$query = "SELECT * FROM admin";
$result = $conn->query($query);

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Geografis</title>
    <link rel="stylesheet" href="layout\style.css">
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

.btn-tambah {
        background-color: #4CAF50; /* Warna hijau */
        color: white;
        border: none;
        padding: 10px 20px;
        text-align: center;
        font-size: 16px;
        border-radius: 5px;
        cursor: pointer;
        transition: 0.3s;
}

.btn-tambah:hover {
    background-color: #45a049; /* Warna hijau lebih gelap */
}

.delete-btn {
    background-color: #dc3545;
    color: white;
}

.delete-btn:hover {
    background-color: #c82333;
}
</style>

    <!-- Sidebar -->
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
                <li class="active">
                    <img src="layout/assets/icon.png" alt="Admin Menu">
                    <a href="Admin.php">ADMIN</a>
                </li>
                <li>
                    <img src="layout/assets/map_icon.png" alt="Persebaran">
                    <a href="Persebaran.php">PERSEBARAN</a>
                </li>
                <li>
                    <img src="layout/assets/map_icon.png" alt="Tambah Persebaran">
                    <a href="tambahpersebaran.php">TAMBAH PERSEBARAN</a>
                </li>
            </ul>
        </nav>            
    </div>

    <!-- Content -->
    <div class="content">
        <header>
            <h1>Sistem Informasi Geografis Masyarakat Miskin Di Tebing Tinggi Okura</h1>
            <div class="search-bar">
                <input type="text" placeholder="Cari...">
            </div>
        </header>

        <!-- Garis Lurus -->
        <div class="horizontal-line"></div>

        <!-- Table Section -->
        <section class="table-section">
            <h2>Data Admin</h2>
            <button class='btn-tambah' onclick="window.location.href='<?php echo htmlspecialchars('tambahAdmin.php'); ?>'">TAMBAH</button>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Nama Lengkap</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['username'] . "</td>";
                            echo "<td>" . $row['password'] . "</td>"; // Tampilkan password terenkripsi
                            echo "<td>" . $row['nama_lengkap'] . "</td>";
                            echo "<td>";
                            echo "<button class='btn-edit' onclick=\"window.location.href='edit_admin.php?id=" . $row['id'] . "'\">EDIT</button>";
                            echo "<button class='btn-delete' data-id='" . $row['id'] . "'>DELETE</button>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>Tidak ada data</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        // Fungsi untuk tombol edit
        document.querySelectorAll('.btn-edit').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                alert('Edit data dengan ID: ' + id);
                // Tambahkan logika edit sesuai kebutuhan
            });
        });

        // Fungsi untuk tombol delete
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    window.location.href = 'delete_admin.php?id=' + id;
                }
            });
        });
    </script>
</body>
</html>

<?php
$conn->close();
?>
