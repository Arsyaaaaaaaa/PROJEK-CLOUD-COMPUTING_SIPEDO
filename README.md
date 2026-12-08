[README.md](https://github.com/user-attachments/files/36036561/README.md)
# SIPEDO — Sistem Informasi Pengelolaan Donasi

Project UAP Praktikum Cloud Computing — Sistem informasi pengelolaan donasi berbasis web (PHP 8.3 MVC & MySQL 8.4) yang dikemas dan dijalankan menggunakan **Docker** dan **Docker Compose**.

## Anggota Kelompok
| No | Nama | NPM |
|----|------|-----|
| 1 | Najwa Nur Alya | 2417052028 |
| 2 | Arsya Fitria Yahdini | 2417052007 |
| 3 | Mutiara Ratu Maulana | 2417052005 |
| 4 | Devina Chilly Rahmawati | 2417052027 |

## Arsitektur & Konfigurasi Docker
Aplikasi dijalankan menggunakan dua service pada `compose.yaml`:
- **`web` (`php:8.3-apache`)**: Dibangun dari `Dockerfile`, menginstal ekstensi `mysqli`, memverifikasi `mysqli`/`fileinfo`/`mbstring`, mengatur konfigurasi PHP (`date.timezone=Asia/Jakarta`, `upload_max_filesize=2M`, `post_max_size=8M`), menyalin source code ke `/var/www/html`, dan memetakan port `8080:80`.
- **`db` (`mysql:8.4`)**: Menyimpan database `sipedo1`, mengimpor `database/schema.sql` dan `database/demo.sql` otomatis saat volume masih kosong, serta dilengkapi `healthcheck`. Service `web` baru dijalankan setelah `db` berstatus `healthy`.
- **Named Volumes**: `mysql_data` (data tabel MySQL) dan `uploads` (`/var/www/html/public/assets/uploads`) agar data transaksi dan bukti transfer tetap tersimpan meskipun container di-restart atau dibuat ulang.

## Struktur MVC

```
sipedo1/
├── Dockerfile                 ← Definisi build image PHP 8.3 + Apache
├── compose.yaml               ← Orkestrasi container web & db + volume
├── .dockerignore              ← File yang dikecualikan dari build context Docker
├── .gitignore                 ← File yang dikecualikan dari Git
├── index.php                  ← Entry point tunggal
├── routes/
│   └── web.php                ← Definisi semua route
├── core/
│   ├── App.php                ← Bootstrap & autoloader
│   ├── Router.php             ← Router sederhana
│   ├── View.php               ← View renderer
│   └── helpers.php            ← Fungsi helper global
├── config/
│   ├── database.php           ← Koneksi MySQL (mendukung env Docker)
│   └── session.php            ← Konfigurasi session & data awal
├── database/
│   ├── schema.sql             ← Skema tabel MySQL
│   └── demo.sql               ← Data akun & program demo
├── app/
│   ├── Controllers/           ← CONTROLLER
│   │   ├── LandingController.php
│   │   ├── AuthController.php
│   │   ├── AppController.php
│   │   ├── DonationController.php
│   │   ├── ProgramController.php
│   │   ├── ProfileController.php
│   │   ├── SettingsController.php
│   │   └── StaffController.php
│   ├── Models/                ← MODEL
│   │   ├── ActivityLogModel.php
│   │   ├── DonationModel.php
│   │   ├── ProgramModel.php
│   │   ├── ProgramStaffModel.php
│   │   ├── SettingsModel.php
│   │   ├── StaffModel.php
│   │   └── UserModel.php
│   └── Views/                 ← VIEW
│       ├── landing/           ← Halaman publik (landing page)
│       ├── auth/              ← Login & register
│       ├── shared/            ← Layout bersama
│       ├── admin/             ← Halaman admin
│       ├── staff/             ← Halaman staff
│       └── donatur/           ← Halaman donatur
└── public/
    └── assets/
        ├── css/               ← Stylesheet
        ├── images/            ← Gambar program & landing page
        └── uploads/           ← File upload (foto, bukti, program)
```

## Alur Navigasi
1. `index.php` → Landing Page (publik)
2. `index.php?route=auth/login` → Halaman Login
3. `index.php?route=app` → Dashboard (setelah login)
4. `index.php?route=app&page=<nama-halaman>` → Halaman spesifik

## Demo Akun
| Role    | Email        | Password |
|---------|--------------|----------|
| Admin   | admin@s.id   | 123      |
| Staff   | staff@s.id   | 123      |
| Donatur | don@s.id     | 123      |

## Menjalankan dengan Docker Desktop (Windows + WSL 2)

Pastikan **WSL 2** dan **Docker Desktop** sudah aktif (`Engine running`), lalu jalankan perintah berikut di terminal (PowerShell / CMD) pada folder proyek yang berisi `compose.yaml`:

```powershell
docker compose version
docker compose up -d --build
docker compose ps
```

Buka **http://localhost:8080/** melalui browser dan login menggunakan akun demo pada tabel di atas.

Untuk menghentikan container:
```powershell
docker compose down
```
*(Tambahkan `-v` hanya jika ingin menghapus volume database dan upload.)*

## Docker Compose di Ubuntu VirtualBox

Salin seluruh folder proyek ke Ubuntu, misalnya ke `~/sipedo1`. Untuk instalasi baru gunakan Docker Engine beserta plugin Compose sesuai [panduan Docker untuk Ubuntu](https://docs.docker.com/engine/install/ubuntu/). Jalankan perintah berikut di terminal Ubuntu dari folder yang berisi `compose.yaml`.

```bash
cd ~/sipedo1
sudo docker compose version
sudo docker compose up -d --build
sudo docker compose ps
```

Buka **http://localhost:8080/** dari browser Ubuntu. Dari Windows, gunakan alamat IP adaptor host-only Ubuntu (lihat `ip -br -4 addr` di VM) dan port 8080. Untuk VM yang hanya memakai NAT, buat aturan port forwarding TCP dari host 127.0.0.1:8080 ke guest port 8080. Masuk dengan akun demo pada tabel di atas.

Service `web` menjalankan Apache dan PHP 8.3. Koneksi MySQL memakai nama service `db` pada jaringan internal Compose. Pada volume database kosong, MySQL 8.4 mengimpor skema lalu akun dan program demo. Database Laragon dan transaksi yang sudah ada di Windows terpisah dari instalasi demo ini. Volume `mysql_data` menyimpan tabel dan volume `uploads` menyimpan gambar bukti, foto profil, serta gambar program.

### Membuktikan data tetap tersimpan

1. Masuk sebagai donatur, kirim donasi dengan bukti gambar, lalu catat kode transaksi di Riwayat.
2. Masuk sebagai staf dan verifikasi transaksi. Periksa kode, nominal, status, dan bukti tersebut.
3. Jalankan perintah berikut. Tunggu sampai database kembali berstatus `healthy`.

```bash
docker compose restart
docker compose ps
```

4. Login kembali bila diminta. Buka Riwayat Donasi atau Rekap Donasi admin. Cocokkan kode dan statusnya, lalu buka gambar bukti yang sama.
5. Untuk demo pembuatan ulang container, jalankan `docker compose down` lalu `docker compose up -d` di folder yang sama. Kedua volume dipakai kembali. Opsi `down -v` menghapus volume database dan unggahan.

Untuk melihat baris transaksi langsung dari MySQL:

```bash
docker compose exec db sh -c 'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE" -e "SELECT kode, amount, status, proof FROM donations ORDER BY id DESC LIMIT 5"'
```

## Menjalankan Secara Lokal Tanpa Docker (Laragon/MySQL)
Folder aplikasi Laragon adalah `sipedo1`. Buka `http://localhost/sipedo1/` saat Apache dan MySQL aktif.

Untuk instalasi baru, buat database kosong `sipedo1` dengan `CHARACTER SET utf8mb4` dan `COLLATE utf8mb4_unicode_ci`. Impor `database/schema.sql` lalu `database/demo.sql` satu kali. Tiga akun demo di atas dapat langsung dipakai. Saldo program awal nol dan bertambah dari transaksi yang diverifikasi. Bukti diunggah ke `public/assets/uploads/proofs` dan lokasi berkasnya disimpan di tabel `donations`.

Konfigurasi koneksi ada di `config/database.php`. Variabel lingkungan opsional: `SIPEDO1_DB_HOST`, `SIPEDO1_DB_USER`, `SIPEDO1_DB_PASSWORD`, `SIPEDO1_DB_NAME`. Aplikasi memerlukan PHP dengan `mysqli` dan `fileinfo`. Koneksi yang gagal akan menampilkan pesan kesalahan agar transaksi tidak tersimpan sementara di sesi.
