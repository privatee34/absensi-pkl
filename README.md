# Sistem Absensi Peserta PKL (Praktik Kerja Lapangan)

Aplikasi Web **Sistem Absensi Peserta PKL** berbasis **Laravel + MySQL** dengan antarmuka **Mobile-First** yang 100% berbahasa Indonesia. Aplikasi ini dirancang khusus untuk siswa/mahasiswa PKL yang melakukan absensi mandiri melalui smartphone dengan validasi lokasi Geolocation GPS & Radius, serta panel kontrol untuk Admin dan Pembimbing Lapangan.

---

## 🌟 Fitur Utama

### 📱 Peran Peserta (Participant)
* **Mobile-First App UI**: Desain responsif menyerupai aplikasi mobile dengan navigasi bawah (*Bottom Navigation*).
* **Absen Masuk & Pulang**: Pencatatan waktu absensi langsung dari server (`Asia/Jakarta`) disertai koordinat Geolocation GPS.
* **Validasi Radius Kantor**: Otomatis memeriksa jarak peserta dari lokasi PKL (Haversine Formula).
* **Riwayat Absensi**: Filter riwayat kehadiran berdasarkan bulan dan status (*Hadir, Izin, Sakit, Alpha*).
* **Pengajuan Izin & Sakit**: Formulir pengajuan izin/sakit disertai dokumen lampiran (Gambar/PDF).
* **Jadwal Kerja PKL**: Melihat jam masuk dan jam pulang dengan *highlight* hari kerja aktif.
* **Profil Peserta**: Mengelola informasi pribadi dan mengunggah foto profil.

### 🛡️ Peran Admin (Administrator)
* **Dashboard Statistik Realtime**: Ringkasan total peserta, sudah absen, belum absen, izin, sakit, dan alpha.
* **Kelola Data Peserta (CRUD)**: Menambah, mengedit, menonaktifkan, dan menghapus akun peserta PKL.
* **Monitoring Absensi & Peta Interactive**: Peta **Leaflet.js + OpenStreetMap** untuk mengecek marker koordinat Geolocation masuk & pulang peserta.
* **Verifikasi Pengajuan**: Menyetujui atau menolak permohonan izin/sakit dengan catatan penolakan.
* **Rekapitulasi Kehadiran**: Laporan kehadiran peserta beserta kalkulasi persentase keikutsertaan.
* **Ekspor Data CSV / Excel**: Mengunduh berkas laporan absensi sesuai filter tanggal dan sekolah.
* **Pengaturan Lokasi & Radius**: Mengubah koordinat Latitude/Longitude kantor dan batas jarak radius absensi (meter).
* **Pengaturan Jadwal Kerja**: Mengubah jam masuk & pulang harian.

### 👥 Peran Pembimbing (Supervisor)
* **Dashboard Pembimbing**: Memantau statistik kehadiran peserta bimbingan.
* **Monitoring Absensi**: Memeriksa daftar jam masuk, jam pulang, dan jarak radius GPS peserta.
* **Tinjau Pengajuan**: Memeriksa dan menyetujui/menolak surat izin & sakit peserta.
* **Rekapitulasi Kehadiran**: Melihat persentase dan rangkuman kehadiran peserta.

---

## 🔑 Akun Demo Pengujian

Aplikasi telah dilengkapi dengan Seeder data demo yang siap digunakan:

| Peran (Role) | Alamat Email | Kata Sandi | Halaman Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@pkl.test` | `password` | `/admin/beranda` |
| **Pembimbing** | `pembimbing@pkl.test` | `password` | `/pembimbing/beranda` |
| **Peserta 01** | `peserta1@pkl.test` | `password` | `/peserta/beranda` |
| **Peserta 02** | `peserta2@pkl.test` | `password` | `/peserta/beranda` |
| **Peserta 03** | `peserta3@pkl.test` | `password` | `/peserta/beranda` |

---

## ⚙️ Persyaratan Sistem

- PHP >= 8.2 (Ekstensi: `PDO`, `Mbstring`, `OpenSSL`, `Tokenizer`, `XML`, `Ctype`, `JSON`)
- Composer >= 2.0
- MySQL / MariaDB Database Server
- Node.js & NPM (Opsional untuk kompilasi aset Vite)

---

## 🚀 Langkah Instalasi & Pengoperasian

### 1. Cloning / Ekstrak Proyek
Masuk ke direktori proyek melalui terminal:
```bash
cd "c:\Users\khann\OneDrive\Desktop\Absen Pkl"
```

### 2. Pemasangan Dependensi PHP
```bash
composer install
```

### 3. Konfigurasi Lingkungan (`.env`)
Salin berkas `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Generate kunci aplikasi Laravel:
```bash
php artisan key:generate
```

### 4. Membuat & Mengatur Database MySQL
1. Buat database baru di MySQL / phpMyAdmin / Laragon dengan nama **`pkl_attendance`**.
2. Buka berkas `.env` dan pastikan konfigurasi MySQL sudah sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=pkl_attendance
   DB_USERNAME=root
   DB_PASSWORD=
   ```

### 5. Jalankan Migrasi & Seeder Data Demo
Jalankan perintah berikut untuk membuat struktur tabel dan mengisi data awal:
```bash
php artisan migrate --seed
```

### 6. Hubungkan Symlink Storage
Agar foto profil dan berkas lampiran izin/sakit dapat diakses oleh publik:
```bash
php artisan storage:link
```

### 7. Jalankan Server Aplikasi
Jalankan server Laravel lokal:
```bash
php artisan serve
```
Akses aplikasi melalui browser: **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---

## 📲 Cara Akses Pengujian di HP (Jaringan Lokal Wi-Fi)

Untuk menguji absensi menggunakan smartphone di Wi-Fi yang sama dengan laptop/komputer pengembang:

### 1. Cek IP Komputer Anda
Di Windows PowerShell / CMD:
```cmd
ipconfig
```
Cari bagian **IPv4 Address**, misalnya `192.168.1.15`.

### 2. Jalankan Laravel Server dengan Host `0.0.0.0`
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

### 3. Buka Browser di Smartphone
Akses menggunakan IP komputer:
```text
http://192.168.1.15:8000
```

> [!IMPORTANT]
> **Catatan Penting Izin Geolocation GPS pada Browser HP:**
> Kebanyakan browser smartphone modern (Chrome/Safari) membatasi fitur `navigator.geolocation` hanya pada protokol **HTTPS** atau `localhost`. 
> 
> **Solusi Pengujian GPS di HP pada Jaringan Lokal:**
> 1. **Google Chrome Android**: Buka `chrome://flags/#unsafely-treat-insecure-origin-as-secure` pada Chrome HP, masukkan `http://192.168.1.15:8000`, lalu pilih *Enabled* dan jalankan ulang browser.
> 2. **Atau Pengujian dengan Tools Tunneling**: Gunakan [ngrok](https://ngrok.com/) atau `localtonet` untuk mendapatkan domain HTTPS gratis:
>    ```bash
>    ngrok http 8000
>    ```
> 3. **Atau Pengujian pada Browser Laptop**: Gunakan fitur *Device Mode (F12 Mobile View)* di Chrome laptop (`http://localhost:8000`) di mana Geolocation aktif secara native.

---

## 🔒 Keamanan & Praktik Terbaik

- **Timezone Server**: Pengaturan `APP_TIMEZONE=Asia/Jakarta` memastikan waktu absensi tidak bisa dimanipulasi dari waktu jam browser pengguna.
- **Identitas Berbasis Sesi**: Controller secara otomatis mengambil identitas dari `auth()->id()` dan mengabaikan `user_id` yang mungkin dikirim dari peretas.
- **Validasi Radius Server-Side**: Perhitungan rumus Haversine dilakukan ulang di server Laravel.
- **Unique Constraint**: Tabel `attendance` menerapkan unik `[user_id, attendance_date]` sehingga mencegah absensi ganda.
- **Role Middleware**: Mencegah akses silang antar Peserta, Pembimbing, dan Admin.

---

## 🌐 Lisensi
Proyek Sistem Absensi Peserta PKL ini dibuat menggunakan Laravel Framework.
