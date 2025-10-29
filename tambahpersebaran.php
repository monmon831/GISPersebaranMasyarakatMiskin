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
// Query untuk mengambil data koordinat
$persebaran = "SELECT id, kpl_keluarga, latitude, longitude FROM persebaran";
$result = $conn->query($persebaran);

$coordinates = [];
if ($result->num_rows > 0) {
    // Ambil data koordinat
    while ($row = $result->fetch_assoc()) {
        $coordinates[] = $row;
    }
} else {
    echo "Tidak ada data persebaran";
}

// Proses data ketika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kpl_keluarga = $_POST['kpl_keluarga'];
    $agt_keluarga = $_POST['agt_keluarga'];
    $kelompok = $_POST['kelompok'];
    $alamat = $_POST['alamat'];
    $longitude = $_POST['longitude'];
    $latitude = $_POST['latitude'];
    $foto_rumah = null;

    // Proses upload file
    if (isset($_FILES['foto_rumah']) && $_FILES['foto_rumah']['error'] == 0) {
        $foto_rumah = file_get_contents($_FILES['foto_rumah']['tmp_name']); // Ambil data binary file
    }

    // Masukkan data ke database
    $stmt = $conn->prepare("INSERT INTO persebaran (kpl_keluarga, agt_keluarga, kelompok, alamat, longitude, latitude, foto_rumah) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $kpl_keluarga, $agt_keluarga, $kelompok, $alamat, $longitude, $latitude, $foto_rumah);

    if ($stmt->execute()) {
        echo '<script>alert("Data berhasil ditambahkan!"); window.location="persebaran.php";</script>';
    } else {
        echo '<script>alert("Gagal menambahkan data.");</script>';
    }

    $stmt->close();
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
    
    <!-- Memuat Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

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

        #map {
            width: 100%;
            height: 500%;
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
                <h2>PILIH LOKASI</h2>
                <form action="tambahpersebaran.php" method="POST" enctype="multipart/form-data">
                    <input type="text" name="kpl_keluarga" placeholder="Nama Kepala Keluarga" required>
                    <input type="number" name="agt_keluarga" placeholder="Jumlah Anggota Keluarga" required>
                    <input type="text" name="kelompok" placeholder="Kelompok PKH" required>
                    <input type="text" name="alamat" placeholder="Alamat" required>
                    <input type="text" name="longitude" placeholder="Koordinat X" required>
                    <input type="text" name="latitude" placeholder="Koordinat Y" required>
                    <p>Foto Rumah: <input type="file" name="foto_rumah" required></p>
                    <button type="submit">SIMPAN</button>
                </form>
            </div>

            <!-- Map Section -->
            <div class="map-container">
                <div id="map"></div>
            </div>
        </div>
    </div>
    <!-- Memuat Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        // Inisialisasi Peta dengan Leaflet
        var map = L.map('map').setView([0.410095, 101.513], 13);  // Koordinat pusat peta

        // Menambahkan Tile Layer (peta OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Data koordinat dari PHP
        var coordinates = <?php echo json_encode($coordinates); ?>;

        // Menambahkan marker untuk setiap titik koordinat
        coordinates.forEach(function(coordinate) {
            var lat = parseFloat(coordinate.latitude);
            var lon = parseFloat(coordinate.longitude);

            // Menambahkan Marker di peta
            var marker = L.marker([lat, lon]).addTo(map);
            marker.bindPopup("<b>" + coordinate.kpl_keluarga + "</b><br/>Latitude: " + lat + "<br/>Longitude: " + lon);
        });
    </script>
</body>
</html>
