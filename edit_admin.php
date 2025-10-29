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

// Ambil data admin berdasarkan ID
$id = $_GET['id'] ?? 1; // Pastikan parameter ID tersedia, gunakan nilai default jika tidak ada.
$query = "SELECT * FROM admin WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

if (!$admin) {
    die("Data admin tidak ditemukan.");
}

// Proses data ketika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : $admin['password'];
    $nama_lengkap = $_POST['nama_lengkap'];

    if (!empty($username) && !empty($password) && !empty($nama_lengkap)) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $updateQuery = "UPDATE admin SET username = ?, password = ?, nama_lengkap = ? WHERE id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("sssi", $username, $password, $nama_lengkap, $id);

        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location.href = 'Admin.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Error: Semua data harus diisi.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Persebaran</title>
    <link rel="stylesheet" href="layout/style.css">

    <!-- Menghubungkan OpenLayers -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ol/6.9.0/ol.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/ol/6.9.0/ol.js"></script>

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

        .sidebar .profile {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar .profile img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            border: 3px solid #fff;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .sidebar h3 {
            font-size: 1.2rem;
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

        .sidebar nav li img {
            margin-right: 10px;
            width: 20px;
            height: 20px;
        }

        .sidebar nav li:hover,
        .sidebar nav li.active {
            background-color: #ff5e62;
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

        /* Form dan Map Container */
        .form-map-container {
            display: flex;
            gap: 20px;
            height: 100%;
        }

        /* Form Input */
        .form-container {
            flex: 1;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-container h2 {
            margin-bottom: 20px;
            font-size: 1.2rem;
        }

        .form-container input,
        .form-container button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .form-container input:focus {
            border-color: #6a82fb;
            outline: none;
        }

        .form-container button {
            background-color: #6a82fb;
            color: white;
            border: none;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #5a72e0;
        }

        /* Map Section */
        .map-container {
            flex: 2;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }

        @media (max-width: 768px) {
            .form-map-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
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
                <li>
                    <img src="layout/assets/icon.png" alt="Admin Menu">
                    <a href="Admin.php">ADMIN</a>
                </li>
                <li>
                    <img src="layout/assets/map_icon.png" alt="Persebaran">
                    <a href="persebaran.php">PERSEBARAN</a>
                </li>
                <li class="active">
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
        </header>

        <!-- Form & Map Container -->
        <div class="form-map-container">
            <!-- Form Section -->
            <div class="form-container">
                <h2>EDIT DATA ADMIN</h2>
                <form action="edit_admin.php?id=<?php echo $id; ?>" method="POST">
                    <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username'], ENT_QUOTES); ?>" required>
                    <input type="password" name="password" placeholder="Isi jika ingin mengganti password">
                    <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($admin['nama_lengkap'], ENT_QUOTES); ?>" required>
                    <button type="submit">SIMPAN</button>
                </form>
            </div>

        </div>
    </div>

    <!-- Menghubungkan main.js -->
    <script type="module" src="openlayer//main.js"></script>

</body>
</html>
