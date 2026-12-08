# SMH Gym Center — Sistem Informasi Gym Kampus UIN SMH Banten

Aplikasi web berbasis **Laravel 11** untuk pengelolaan operasional **SMH Gym Center (UIN Sultan Maulana Hasanuddin Banten)**, meliputi pendaftaran membership, verifikasi pembayaran, check-in pengunjung, BMI tracker, Gym Story, dan Lost & Found / Maintenance Alat.

---

## Fitur Utama

- **Dual Theme (Obsidian Dark & Gold Luxury + Light Mode)**
  - Tema default **Dark Luxury** (Obsidian & Champagne Gold) dengan tombol toggle **Dark / Light** di navbar yang tersimpan di `localStorage` dan sinkron dengan seluruh komponen Bootstrap 5.3 & grafik Chart.js.
- **Pendaftaran Membership & Dashboard Pembayaran**
  - Estimasi harga otomatis sesuai paket (`Harian` / `Bulanan`), jenis pendaftaran (`Baru` / `Renewal`), dan durasi (`1 hari`, `1 bulan`, `3 bulan`, `6 bulan`), beserta tanggal kedaluwarsa (`expires_at`).
  - Upload bukti pembayaran nyata ke `storage/app/public/payment-proofs`.
  - Proteksi akses `/payment/{member}` dan `/receipt/{member}` berbasis kepemilikan akun, signed URL, dan sesi pendaftar.
  - Verifikasi pembayaran oleh admin (`Setujui & Aktifkan` / `Tolak`) dan cetak struk/invoice.
- **Dashboard Admin & Dashboard Member**
  - Grafik analitik *real-time* dari database (pendapatan bulanan, distribusi paket, status pembayaran, dan riwayat BMI user).
- **Check-in Pengunjung (`visits`)**
  - Check-in cepat dari daftar member aktif maupun pengunjung harian, serta pencatatan waktu check-out.
- **BMI Calculator & Tracker**
  - Perhitungan BMI lengkap dengan rekomendasi latihan & nutrisi; riwayat tersimpan otomatis ke `bmi_records` untuk user yang login.
- **Gym Story & Lost & Found**
  - Pengunjung dapat mengirim kisah transformasi (menunggu moderasi admin sebelum tayang) serta laporan barang hilang / kerusakan alat dengan filter pencarian.

---

## Kebutuhan Sistem (Lokal)

- PHP >= 8.2 (ekstensi `pdo_mysql` / `pdo_sqlite`, `mbstring`, `openssl`, `gd`)
- Composer 2.x
- Node.js >= 20 & npm
- MySQL / MariaDB (atau SQLite untuk pengujian)

---

## Cara Menjalankan di Lokal

1. **Clone repository & masuk ke folder proyek:**
   ```bash
   git clone https://github.com/<username>/<nama-repo>.git
   cd GYM_UIN_DEPLOY
   ```
2. **Install dependency PHP & JavaScript:**
   ```bash
   composer install
   npm install
   ```
3. **Salin file environment & generate application key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Di Windows PowerShell gunakan `Copy-Item .env.example .env`)*
4. **Konfigurasi database di `.env`:**
   Buat database MySQL bernama `gym_kampus`, lalu sesuaikan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=gym_kampus
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. **Jalankan migrasi, seeder, dan storage link:**
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
6. **Build aset frontend & jalankan server:**
   ```bash
   npm run build
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

---

## Akun Default (Seeder)

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gym.test` | `password` |
| **Member (User)** | `user@gym.test` | `password` |

---

## Menjalankan Pengujian (Testing)

Proyek ini menggunakan SQLite `:memory:` pada `phpunit.xml` agar test berjalan cepat tanpa mengganggu database lokal:

```bash
php artisan test
```

---

## Deploy ke Railway / Render (Docker)

Repository ini sudah dilengkapi `Dockerfile`, `.dockerignore`, dan `docker/start.sh`.

1. Push repository ke GitHub (`main` branch).
2. Buat service baru di **Railway** atau **Render** dengan runtime **Docker**.
3. Tambahkan service database (**MySQL** atau **PostgreSQL**) dan set Environment Variables:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY=` *(isi hasil `php artisan key:generate --show`)*
   - `APP_URL=https://<domain-anda>`
   - `DB_CONNECTION=mysql` *(atau `pgsql`)*
   - `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
   - `RUN_MIGRATIONS=true`
   - `RUN_SEED=true` *(ubah menjadi `false` setelah deploy pertama selesai)*
