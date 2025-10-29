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

// Ambil data persebaran berdasarkan ID
$id = $_GET['id'] ?? 1; // Pastikan parameter ID tersedia, gunakan nilai default jika tidak ada.
$query = "SELECT * FROM persebaran WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$persebaran = $result->fetch_assoc();

if (!$persebaran) {
    die("Data persebaran tidak ditemukan.");
}

// Simpan perubahan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $kpl_keluarga = $_POST['kpl_keluarga'];
    $agt_keluarga = $_POST['agt_keluarga'];
    $kelompok = $_POST['kelompok'];
    $alamat = $_POST['alamat'];
    $foto_rumah = $_FILES['foto_rumah']['tmp_name'] ? file_get_contents($_FILES['foto_rumah']['tmp_name']) : NULL;


    // Proses gambar upload sebagai BLOB
    $foto_rumah = null;
    if (isset($_FILES['foto_rumah']) && $_FILES['foto_rumah']['error'] == 0) {
        $foto_rumah_tmp = $_FILES['foto_rumah']['tmp_name'];
        $foto_rumah_data = file_get_contents($foto_rumah_tmp); // Membaca gambar sebagai data biner
    } else {
        $foto_rumah_data = $persebaran['foto_rumah']; // Gunakan gambar lama jika tidak ada yang baru
    }

    $update_query = "UPDATE persebaran SET 
                     kpl_keluarga = ?, 
                     agt_keluarga = ?, 
                     kelompok = ?, 
                     alamat = ?,
                     foto_rumah = ?
                     WHERE id = ?";
    $stmt = $conn->prepare($update_query);
    
    // Periksa apakah foto ada atau tidak
    if ($foto_rumah !== NULL) {
        $stmt->bind_param("sisisi", $kpl_keluarga, $agt_keluarga, $kelompok, $alamat, $foto_rumah_data, $id);
    } else {
        $stmt->bind_param("sisis", $kpl_keluarga, $agt_keluarga, $kelompok, $alamat, $id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('Data berhasil diperbarui');</script>";
        echo "<script>window.location.href = 'persebaran.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data');</script>";
    }

    $stmt->close();
}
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
                <h2>EDIT DATA PERSEBARAN</h2>
                <form action="edit_persebaran.php?id=<?php echo $id; ?>" method="POST">
                    <input type="text" name="kpl_keluarga" value="<?php echo htmlspecialchars($persebaran['kpl_keluarga'], ENT_QUOTES); ?>" required>
                    <input type="number" name="agt_keluarga" value="<?php echo htmlspecialchars($persebaran['agt_keluarga'], ENT_QUOTES); ?>" required>
                    <input type="text" name="kelompok" value="<?php echo htmlspecialchars($persebaran['kelompok'], ENT_QUOTES); ?>" required>
                    <input type="text" name="alamat" value="<?php echo htmlspecialchars($persebaran['alamat'], ENT_QUOTES); ?>" required>
                    <input type="text" name="longitude" value="<?php echo htmlspecialchars($persebaran['longitude'], ENT_QUOTES); ?>" required>
                    <input type="text" name="latitude" value="<?php echo htmlspecialchars($persebaran['latitude'], ENT_QUOTES); ?>" required>

                    <!-- Input untuk mengganti gambar -->
                    <div>
                        <label for="foto_rumah">Foto Rumah (opsional):</label>
                        <input type="file" name="foto_rumah" accept="image/*">
                        <?php if ($persebaran['foto_rumah']) { ?>
                            <p>Gambar saat ini: 
                                <img src="data:image/jpeg;base64,<?php echo base64_encode($persebaran['foto_rumah']); ?>" alt="Current Image" style="width: 100px; height: auto;">
                            </p>
                        <?php } ?>
                    </div>

                    <button type="submit">SIMPAN</button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>
