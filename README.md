# WebGIS Rambu Bandung

**Sebaran Rambu Pemberhentian Transportasi Umum Kota Bandung**

| | |
|---|---|
| **Mata kuliah** | Praktikum Pemrograman Geospasial: Web (SVIG223324) |
| **Nama** | Galih Dwi Melandri |
| **NIM** | 25/562161/SV/26749 |

---

## 1. Nama Produk

**WebGIS Rambu Bandung**, aplikasi web untuk menampilkan, mencari, dan mengelola data sebaran rambu pemberhentian transportasi umum di Kota Bandung.

## 2. Deskripsi Produk

WebGIS Rambu Bandung memadukan peta interaktif dan pengelolaan data atribut dalam satu aplikasi dengan tiga halaman yang saling terhubung:

- **Beranda**: ringkasan data (total rambu, jumlah titik di peta, jumlah jenis rambu) dan kartu per jenis rambu yang menuju peta terfilter.
- **Peta**: menampilkan seluruh titik rambu dari layer **WMS GeoServer `pgweb:rambu`** di atas peta dasar **OpenStreetMap** atau **Citra satelit**. Pengguna dapat mencari jalan atau lokasi, memfilter jenis rambu, mengaktifkan/menonaktifkan layer **WMS** dan **WFS** lewat kontrol layer, dan mengklik titik untuk melihat popup detail.
- **Tabel data**: menampilkan seluruh data rambu dari database dengan pencarian dan filter jenis, serta fitur **CRUD** lengkap (Tambah, Edit, Hapus). Tombol **Tentang** pada navbar menampilkan identitas praktikum.

Titik rambu tidak diklasterkan: semua titik tampil bersamaan dengan ukuran simbol tetap, termasuk titik yang berdekatan atau bertumpuk. Setiap data yang ditambah atau diedit langsung memperbarui kolom geometri sehingga titik baru muncul di layer GeoServer.

**Sumber data:** Dataset *Sebaran Rambu Pemberhentian Transportasi Umum* dari Dinas Perhubungan Kota Bandung, dipublikasikan melalui Portal Geodata Kota Bandung pada 25 Juni 2026 (kategori Transportasi, jenis data vektor, lisensi Public Domain). Tautan: [geodata.bandung.go.id/catalogue/#/dataset/232](https://geodata.bandung.go.id/catalogue/#/dataset/232)

## 3. Teknologi Pembangun Produk

| Teknologi | Dipakai untuk |
|---|---|
| HTML dan CSS | Struktur halaman dan tema hitam-merah-putih (`assets/style.css`) |
| JavaScript | Logika peta, filter, dan interaksi (`assets/peta.js`, `assets/tabel.js`) |
| Bootstrap 5.3.8 | Navbar, grid, tabel, form, modal |
| PHP (mysqli) | Membaca dan menulis database, merangkai halaman, proxy WFS |
| MySQL | Database `pgweb_rambu`, tabel `rambu` |
| GeoServer (WMS dan WFS) | Layer `pgweb:rambu` sebagai layer utama (WMS) dan layer opsional (WFS) |
| Leaflet 1.9.4 | Peta, popup, kontrol layer dan peta dasar |
| OpenStreetMap dan Esri World Imagery | Peta dasar (tanpa API key) |
| XAMPP (Apache + MySQL) | Lingkungan menjalankan aplikasi secara lokal |

## 4. Tangkapan Layar Komponen Penting

### Beranda
![Halaman Beranda](screenshots/01-beranda.png)
*Halaman Beranda: ringkasan statistik data dan kartu jenis rambu.*

### Peta
![Peta dengan basemap OpenStreetMap](screenshots/02-peta-osm.png)
*Halaman Peta dengan peta dasar OpenStreetMap dan layer WMS GeoServer `pgweb:rambu`.*

![Peta dengan citra satelit](screenshots/03-peta-citra.png)
*Peta dasar diganti ke Citra satelit; titik rambu tetap tampil.*

![Kontrol layer](screenshots/04-kontrol-layer.png)
*Kontrol layer: pilihan peta dasar serta opsi aktif/nonaktif layer WMS dan WFS.*

![Popup titik rambu](screenshots/05-peta-popup.png)
*Popup detail rambu (jenis, ruas jalan, lokasi, sumber, tahun, koordinat) saat titik diklik.*

![Layer WFS aktif](screenshots/06-peta-wfs.png)
*Layer WFS diaktifkan bersama WMS (titik putih bertepi merah adalah layer WFS).*

### Tabel Data dan CRUD
![Tabel data](screenshots/07-tabel-data.png)
*Halaman Tabel Data dengan pencarian, filter jenis rambu, dan tombol aksi. Tombol Tambah Data dan Tentang ada di navbar.*

![Modal Tentang Praktikum](screenshots/08-modal-tentang.png)
*Modal "Tentang Praktikum" berisi identitas praktikum, nama, dan NIM.*

![Form tambah data](screenshots/09-tambah-data.png)
*Form Tambah Data (Create).*

![Form edit data](screenshots/10-edit-data.png)
*Form Edit Data (Update).*

![Konfirmasi hapus data](screenshots/11-hapus-data.png)
*Konfirmasi Hapus Data (Delete).*

### GeoServer dan Database
![Layer pgweb:rambu di GeoServer](screenshots/12-geoserver-layer-preview.png)

*Layer `pgweb:rambu` pada GeoServer (Layer Preview).*

![Tabel rambu di MySQL](screenshots/13-database-mysql.png)
*Tabel `rambu` pada database `pgweb_rambu` di MySQL (phpMyAdmin).*

---

## Cara Menjalankan di XAMPP

1. Buka **XAMPP Control Panel**, jalankan **Apache** dan **MySQL**.
2. Jalankan **GeoServer** (`http://localhost:8080/geoserver`) dan pastikan layer `pgweb:rambu` dapat dibuka lewat *Layer Preview*.
3. Pastikan database `pgweb_rambu` dengan tabel `rambu` sudah tersedia di MySQL (database tidak ikut dalam repository ini).
4. Salin folder proyek ini ke `C:\xampp\htdocs\` sehingga terbentuk `C:\xampp\htdocs\rambu-bandung\`.
5. Buka `http://localhost/rambu-bandung/` di browser.
6. Komputer harus tersambung internet, karena Bootstrap, Leaflet, font, dan peta dasar dimuat dari CDN.

### Konfigurasi

Semua pengaturan ada di bagian atas `koneksi.php`:

```php
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "pgweb_rambu";

define('WMS_URL',   'http://localhost:8080/geoserver/pgweb/wms');
define('WMS_LAYER', 'pgweb:rambu');
define('WFS_URL',   'http://localhost:8080/geoserver/pgweb/wfs');
```

Ubah hanya jika user/password MySQL berbeda, atau GeoServer memakai port lain (ubah `WMS_URL` dan `WFS_URL` bersama-sama).

## Struktur Folder

```
rambu-bandung/
├── index.php            Beranda (statistik dari database)
├── peta.php             WebGIS (Leaflet + WMS/WFS GeoServer)
├── tabel.php            Tabel seluruh data, edit, hapus
├── tambah.php           Form dan proses tambah data
├── edit.php             Form dan proses edit data
├── hapus.php            Proses hapus data (hanya POST)
├── wfs.php              Perantara (proxy) ke WFS GeoServer
├── koneksi.php          Konfigurasi, koneksi database, fungsi bantu
├── includes/
│   ├── header.php       <head>, navbar, dan modal Tentang
│   ├── footer.php       Footer dan pemuatan script
│   └── form_rambu.php   Form yang dipakai tambah.php dan edit.php
├── assets/
│   ├── style.css        Tema
│   ├── peta.js          Logika peta
│   └── tabel.js         Pencarian, filter jenis, dan modal hapus
├── screenshots/         Tangkapan layar untuk README
└── geoserver/
    └── rambu_netflix.sld   (opsional) gaya titik merah untuk layer WMS
```

## Cara Kerja Singkat

**Alur data:** MySQL (tabel `rambu`) → GeoServer (layer `pgweb:rambu`, layanan WMS/WFS) → Leaflet. PHP membaca MySQL secara terpisah untuk popup, tabel, dan statistik.

**Peta.** Peta dasar dan layer data dipisah: mengganti peta dasar tidak menghapus titik, karena WMS digambar di pane tersendiri yang selalu berada di atas peta dasar. Layer WMS (aktif bawaan) menggambar semua titik; layer WFS (opsional) mengambil titik dari GeoServer sebagai GeoJSON lewat `wfs.php`, yaitu perantara PHP agar browser tidak terkena pembatasan CORS. Pencarian dan filter jenis dikirim ke WMS dan WFS sebagai `CQL_FILTER`.

**CRUD.** Memakai prepared statement, validasi koordinat, dan hapus lewat form POST dengan konfirmasi modal. Setiap tambah dan edit memanggil `sinkron_geom()` untuk membentuk kolom `geom` dari `x` dan `y`.

### Gaya simbol WMS (opsional)

Tanpa langkah ini, WMS memakai gaya titik bawaan GeoServer. Untuk titik merah bergaya tema:

1. GeoServer: **Styles → Add a new style**, workspace `pgweb`, unggah `geoserver/rambu_netflix.sld` → **Submit**.
2. **Layers → pgweb:rambu → Publishing → Default Style** → pilih `pgweb:rambu_netflix` → **Save**.

## Pemecahan Masalah

| Gejala | Penyebab dan solusi |
|---|---|
| "Koneksi database gagal" | MySQL belum jalan, atau user/password di `koneksi.php` berbeda. |
| Titik tidak tergambar dan muncul peringatan WMS | GeoServer mati, atau `WMS_URL`/`WMS_LAYER` tidak sesuai. Cek lewat Layer Preview. |
| Peringatan "Layer WFS tidak dapat dimuat" | GeoServer mati, `WFS_URL` tidak sesuai, atau layanan WFS dinonaktifkan. Cek `http://localhost:8080/geoserver/pgweb/wfs?request=GetCapabilities`. |
| Titik baru tidak muncul di WMS | Pastikan kolom `geom` terisi: `SELECT ST_AsText(geom) FROM rambu ORDER BY id DESC LIMIT 1`. |
| Peta dasar tidak tampil | Butuh internet. Muat ulang halaman, lalu coba ganti peta dasar lewat ikon layer. |
| Tampilan lama masih muncul | Tekan `Ctrl + F5` agar cache browser diganti. |
