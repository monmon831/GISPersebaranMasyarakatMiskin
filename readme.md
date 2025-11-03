# Sistem Informasi Geografis Persebaran Masyarakat Miskin

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![OpenLayers](https://img.shields.io/badge/OpenLayers-1F6B75?style=flat&logo=openlayers&logoColor=white)](https://openlayers.org)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=flat&logo=mysql&logoColor=white)](https://www.mysql.com)

Sistem Informasi Geografis untuk memetakan persebaran masyarakat miskin di Kelurahan Tebing Tinggi Okura, Kecamatan Rumbai Timur, Kota Pekanbaru, Provinsi Riau.

## 📋 Deskripsi Proyek

Proyek ini dikembangkan sebagai solusi digital untuk membantu pemerintah Kelurahan Tebing Tinggi Okura dalam mengelola dan memvisualisasikan data persebaran masyarakat miskin yang terdaftar dalam Program Keluarga Harapan (PKH). Sistem ini mengintegrasikan teknologi pemetaan berbasis web dengan database untuk memberikan informasi yang akurat dan mudah diakses.

### Latar Belakang

Kelurahan Tebing Tinggi Okura memiliki:
- Luas wilayah: 7.000 Ha
- Jumlah penduduk: ~3.192 jiwa (2024)
- Wilayah administratif: 6 RW dan 19 RT
- Keluarga PKH: ~50 keluarga (2024)

Pertambahan penduduk berdampak pada peningkatan jumlah keluarga miskin yang membutuhkan bantuan sosial, sehingga diperlukan sistem yang dapat memetakan dan menganalisis persebaran mereka secara efektif.

## ✨ Fitur Utama

### Untuk Admin
- 🔐 **Autentikasi**: Login dengan username dan password
- 📍 **Manajemen Data**: Tambah, edit, dan hapus data penduduk miskin
- 🗺️ **Input Koordinat**: Menambahkan titik koordinat (longitude & latitude)
- 📸 **Upload Foto**: Menyimpan foto rumah keluarga miskin
- 👥 **Manajemen Pengguna**: Mengelola akun admin

### Untuk Pengguna Umum
- 🗺️ **Peta Interaktif**: Visualisasi persebaran masyarakat miskin
- 🔍 **Pencarian**: Fitur search untuk menemukan data dengan cepat
- 📊 **Kategori**: Menampilkan data berdasarkan kategori tertentu
- ℹ️ **Info Detail**: Popup informasi lengkap saat marker dipilih

## 🛠️ Teknologi yang Digunakan

### Backend
- **Laravel**: Framework PHP untuk logika backend
- **MySQL**: Database management system
- **XAMPP**: Local development server

### Frontend
- **OpenLayers**: Library JavaScript untuk peta interaktif
- **HTML/CSS/JavaScript**: Antarmuka pengguna
- **Blade Template**: Laravel templating engine

### Tools Development
- **Visual Studio Code**: Code editor
- **Figma**: Design mockup dan UI/UX
- **ArcMap**: Pengolahan data geospasial
- **Git/GitHub**: Version control

## 📦 Instalasi

### Prasyarat
- PHP >= 8.0
- Composer
- MySQL
- XAMPP atau web server lain
- Node.js & NPM (opsional)

### Langkah Instalasi

1. **Clone repository**
```bash
git clone https://github.com/username/wsig-tto.git
cd wsig-tto
```

2. **Install dependencies**
```bash
composer install
```

3. **Setup environment**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Konfigurasi database**

Edit file `.env` sesuaikan dengan konfigurasi database Anda:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wsig_tto
DB_USERNAME=root
DB_PASSWORD=
```

5. **Buat database**

Buat database baru di MySQL dengan nama `wsig_tto`

6. **Buat tabel**

Jalankan SQL berikut di phpMyAdmin atau MySQL client:

```sql
-- Tabel Admin
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(255) NOT NULL
);

-- Tabel Data Penduduk Miskin
CREATE TABLE datapendudukmiskin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nm_anggota VARCHAR(255) NOT NULL,
    longitude DECIMAL(10, 8) NOT NULL,
    latitude DECIMAL(10, 8) NOT NULL,
    alamat TEXT NOT NULL,
    kpl_keluarga VARCHAR(255) NOT NULL,
    agt_keluarga INT NOT NULL,
    kelompok VARCHAR(255) NOT NULL,
    foto_rumah LONGBLOB
);
```

7. **Jalankan aplikasi**
```bash
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 📁 Struktur Database

### Tabel: admin
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| username | VARCHAR(255) | Username admin |
| password | VARCHAR(255) | Password (hashed) |
| nama_lengkap | VARCHAR(255) | Nama lengkap admin |

### Tabel: datapendudukmiskin
| Field | Type | Description |
|-------|------|-------------|
| id | INT | Primary key |
| nm_anggota | VARCHAR(255) | Nama anggota keluarga |
| longitude | DECIMAL(10,8) | Koordinat longitude |
| latitude | DECIMAL(10,8) | Koordinat latitude |
| alamat | TEXT | Alamat lengkap |
| kpl_keluarga | VARCHAR(255) | Nama kepala keluarga |
| agt_keluarga | INT | Jumlah anggota keluarga |
| kelompok | VARCHAR(255) | Kelompok PKH |
| foto_rumah | LONGBLOB | Foto rumah (binary) |

## 🗺️ Implementasi Peta (OpenLayers)

### Format Data GeoJSON

Data koordinat disimpan dalam format GeoJSON dan ditampilkan menggunakan OpenLayers. Contoh struktur:

```javascript
{
  "type": "FeatureCollection",
  "features": [
    {
      "type": "Feature",
      "geometry": {
        "type": "Point",
        "coordinates": [longitude, latitude]
      },
      "properties": {
        "nama": "Nama Kepala Keluarga",
        "alamat": "Alamat",
        "foto": "path/to/foto.jpg"
      }
    }
  ]
}
```

### Folder Gambar

Simpan foto rumah di folder `public/gambar/` dengan nama file yang sesuai dengan data di database.

## 🎯 Tujuan Proyek

1. Memetakan persebaran masyarakat miskin di Kelurahan Tebing Tinggi Okura menggunakan SIG
2. Mengidentifikasi wilayah yang paling terdampak kemiskinan
3. Memahami faktor-faktor yang mempengaruhi kemiskinan (akses pendidikan, kesehatan, pekerjaan)
4. Membantu kelurahan dalam pengambilan keputusan dan alokasi bantuan yang lebih efektif

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan akademik di Politeknik Caltex Riau.

---

# OpenLayers + Vite

This example demonstrates how the `ol` package can be used with [Vite](https://vitejs.dev/).

To get started, run the following (requires Node 14+):

    npx create-ol-app my-app --template vite

Then change into your new `my-app` directory and start a development server (available at http://localhost:5173):

    cd my-app
    npm start

To generate a build ready for production:

    npm run build

Then deploy the contents of the `dist` directory to your server.  You can also run `npm run serve` to serve the results of the `dist` directory for preview.
