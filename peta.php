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
$persebaran = "SELECT id, kpl_keluarga, latitude, longitude, agt_keluarga, alamat, kelompok FROM persebaran";
$result = $conn->query($persebaran);

$kelompok = [];
$coordinates = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $coordinates[] = $row;
        if (!in_array($row['kelompok'], $kelompok)) {
            $kelompok[] = $row['kelompok'];
        }
    }
} else {
    echo "Tidak ada data persebaran";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Persebaran</title>
    <link rel="stylesheet" href="layout/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(to bottom, #6a82fb, #3b60e4);
            color: white;
            padding: 20px 0;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
            background-color: #6a82fb;
            color: white;
            padding: 15px;
            border-radius: 8px;
        }

        .content {
            flex: 1;
            padding: 20px;
        }

        #map {
            width: 100%;
            height: 90vh;
        }

        /* Checkbox di pojok kanan atas */
        .checkbox-container {
            position: absolute;
            top: 100px;
            right: 20px;
            background: rgba(255, 255, 255, 0.9);
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
            z-index: 1000;
        }

        .checkbox-container input[type="checkbox"] {
            width: 15px;
            height: 15px;
            margin-right: 5px;
        }

        .checkbox-container label {
            font-size: 14px;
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
                <li class="active">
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
        </header>
        <!-- Checkbox di pojok kanan atas -->
        <div class="checkbox-container">
            <?php foreach ($kelompok as $group): ?>
                <div>
                    <input type="checkbox" id="kelompok-<?= $group ?>" class="kelompok-checkbox" data-kelompok="<?= $group ?>">
                    <label for="kelompok-<?= $group ?>"><?= $group ?></label>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Map -->
        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        var map = L.map('map').setView([0.60472, 101.5222], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Data koordinat dari PHP
        var coordinates = <?php echo json_encode($coordinates); ?>;
        console.log("Data Koordinat:", coordinates);  // Debug

        var markers = {};

        // Warna untuk setiap kelompok
        var kelompokColors = {
            <?php foreach ($kelompok as $group): ?>
                "<?= $group ?>": "<?= sprintf('#%06X', mt_rand(0, 0xFFFFFF)) ?>",
            <?php endforeach; ?>
        };

        function createColoredIcon(color) {
            return L.divIcon({
                className: 'custom-div-icon',
                html: `<div style="background-color: ${color}; width: 20px; height: 20px; border-radius: 50%; border: 3px solid #fff;"></div>`,
                iconSize: [20, 20],
                iconAnchor: [15, 15],
                popupAnchor: [0, -15]
            });
        }


        function addMarker(coordinate) {
            var lat = parseFloat(coordinate.latitude);
            var lon = parseFloat(coordinate.longitude);
            var color = kelompokColors[coordinate.kelompok] || '#3388ff';

            var popupContent = `
                <b>${coordinate.kpl_keluarga}</b><br/>
                Anggota Keluarga: ${coordinate.agt_keluarga}<br/>
                Alamat: ${coordinate.alamat}<br/>
                Kelompok: ${coordinate.kelompok}
            `;

            var marker = L.marker([lat, lon], { icon: createColoredIcon(color) }).addTo(map);
            marker.bindPopup(popupContent);
            markers[coordinate.id] = marker;
        }

        function updateMarkers() {
            // Hapus semua marker
            Object.keys(markers).forEach(function(id) {
                map.removeLayer(markers[id]);
            });
            markers = {};

            // Tambahkan marker sesuai checkbox
            document.querySelectorAll('.kelompok-checkbox').forEach(function(checkbox) {
                if (checkbox.checked) {
                    var kelompok = checkbox.dataset.kelompok;
                    console.log("Menampilkan kelompok: " + kelompok);  // Debug
                    coordinates.filter(c => c.kelompok === kelompok).forEach(addMarker);
                }
            });
        }

        // Event listener checkbox
        document.querySelectorAll('.kelompok-checkbox').forEach(function(checkbox) {
            checkbox.addEventListener('change', updateMarkers);
        });
    </script>
</body>
</html>
