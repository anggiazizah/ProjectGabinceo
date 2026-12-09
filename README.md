1. Nama dan Deskripsi Aplikasi<br>
   Gabinceo merupakan nama brand untuk usaha es gabin (es krim yang diletakkan di tengah biskuit). Aplikasi ini digunakan untuk mengelola penjualan dari awal sampai akhir, mulai dari stok bahan baku, produksi, pre-order pelanggan, penjualan langsung, sampai rekap laporan.

   a. Peran pengguna<br>
   | Peran | Kegiatan utama |
   | :----------------------- | :------------------------------------------------------------------------------------------------------------- |
   | Guest | Melihat katalog produk, mendaftar, dan login |
   | Pembeli (Role 2) | Membuat pre-order, mengunggah bukti bayar, dan melihat riwayat pre-order miliknya |
   | Admin / Penjual (Role 1) | Mengelola data master, memproses pre-order, mencatat penjualan, pembelian bahan, produksi, dan melihat laporan |

   b. Alur singkat<br>
   Admin membeli bahan baku dari supplier (Pembelian Bahan), stok bahan bertambah.
   Admin membuat es gabin (Produksi): stok bahan berkurang, stok produk bertambah.
   Pembeli memesan lewat Pre-Order. Admin menyetujui (stok produk berkurang) dan memverifikasi pembayaran.
   Setelah pesanan sampai, Admin menekan Selesai (sudah diantar): pre-order otomatis tercatat sebagai Penjualan.
   Penjualan langsung di tempat (misalnya SD dan CFD) dicatat Admin langsung lewat menu Penjualan.
   Admin melihat Laporan dan dapat mengekspornya ke PDF atau Excel.

   c. Teknologi<br>
   Laravel 13, PHP 8.3, PostgreSQL
   Blade, Bootstrap (laravel/ui), Vite
   DomPDF dan Maatwebsite Excel untuk ekspor laporan
   Docker (Nginx, PHP-FPM, PostgreSQL 16), opsional

2. Daftar Anggota dan Pembagian Peran<br>
   | Nama | NIM | Peran | Master | Transaksi |
   | :-------------------- | :-------- | :----------------------------------------------------------------------------------------- | :------------ | ------------------------------- |
   | Anggi Nur Azizah | 434251052 | Pengelolaan repository dan branch, autentikasi, RBAC (tabel role, middleware), seeder akun | M1 Produk | T5 Login dan Registrasi |
   | Shafilla Anaya Nur W. | 434251039 | Layout Blade, halaman Guest, dashboard setiap role | M2 Bahan Baku | T1 Pre-Order |
   | Yosi Syafitri Pramono | 434251070 | Pengujian otomatis, README dan ERD, Docker (opsional) | M3 Supplier | T2 Penjualan |
   | Jullet Sophia Thenu | 434251045 | Laporan dengan Query Builder, review pull request | - | T3 Pembelian Bahan, T4 Produksi |

3. ERD<br>
   ![ERD ProjectGabinceo](docs/gabinceo_erd.png)

4. Matriks Hak Akses<br>
   | Fitur | Guest | Role 2 (Pembeli) | Role 1 (Admin) |
   | :---------------------- | :---------------- | :--------------------------- | :------------- |
   | Dashboard | - | R | R |
   | M1 Produk | R (Lewat Katalog) | R (Katalog & form pre order) | CRUD |
   | M2 Bahan Baku | - | - | CRUD |
   | M3 Supplier | - | - | CRUD |
   | T1 Pre-Order | - | CRU (miliknya, update menggunggah bukti bayar) | RU |
   | T2 Penjualan | - | - | CRU |
   | T3 Pembelian Bahan | - | - | CRD |
   | T4 Produksi | - | - | CRD |
   | T5 Login dan Registrasi | CU (update: mengganti password saat pembeli dan admin belum login, masih guest) | - | - |
   | Laporan Rekap | - | - | R |

5. Daftar data Master dan Transaksi<br>
   | Nama | Keterangan | Penanggung jawab |
   | :---------------------- | :-------------------------------------------------------------------------------------------------------------------------- | :--------------- |
   | M1 Produk | Varian es gabin: nama, harga, stok, foto | Anggi |
   | M2 Bahan Baku | Bahan produksi: satuan, stok, stok minimum, supplier | Shafilla |
   | M3 Supplier | Tempat pembelian bahan baku | Yosi |
   | T1 Pre-Order | Pesanan diantar: header dan detail, alur status dua role (Pembeli mengajukan, Admin menyetujui, menolak, dan menyelesaikan) | Shafilla |
   | T2 Penjualan | Nota penjualan langsung dan hasil pre-order: header dan detail dengan DB::transaction(), metode dan status bayar | Yosi |
   | T3 Pembelian Bahan | Pembelian bahan baku dari supplier, menambah stok bahan | Jullet |
   | T4 Produksi | Pembuatan produk dari bahan baku, mengurangi stok bahan dan menambah stok produk | Jullet |
   | T5 Login dan Registrasi | Pendaftaran akun Pembeli dan pencatatan riwayat login | Anggi |

6. Cara Instalasi dan Menjalankan<br>
   a. Manual<br>
   Syarat: PHP 8.3 atau lebih baru (ekstensi pdo_pgsql, gd, zip), Composer 2, Node.js 22, dan PostgreSQL.
   1. Clone repository dan masuk ke foldernya
      perintah:
      `git clone https://github.com/anggiazizah/ProjectGabinceo.git`
      `cd ProjectGabinceo`
   2. Buat database kosong bernama ProjectGabinceo di PostgreSQL
   3. Pasang dependensi PHP
      perintah:
      `composer install`
   4. Salin berkas konfigurasi, lalu sesuaikan bagian database (DB_CONNECTION=pgsql, DB_HOST=127.0.0.1, DB_PORT=5432, DB_DATABASE=ProjectGabinceo, DB_USERNAME, DB_PASSWORD)
      perintah:
      `cp .env.example .env`
      (Windows cmd: copy .env.example .env)
   5. Buat kunci aplikasi
      perintah:
      `php artisan key:generate`
   6. Buat tabel dan isi data awal dari seeder
      perintah:
      `php artisan migrate --seed`
   7. Buat tautan folder unggahan (foto produk dan bukti bayar).
      perintah:
      `php artisan storage:link`
   8. Pasang dan bangun aset CSS dan JS
      perintah:
      `npm install`
      `npm run build`
   9. Jalankan aplikasi, lalu buka http://localhost:8000
      perintah:
      `php artisan serve`

   b. Docker<br>
   Syarat: Docker Desktop (Windows: WSL 2 aktif) atau Docker Engine dengan plugin Compose. Port 8080 dan 5433 tidak sedang dipakai.
   Di Windows, jalankan dari filesystem WSL (misalnya ~/ProjectGabinceo). Menjalankan dari drive Windows membuat akses berkas lambat dan dapat menghasilkan error 504 Gateway Time-out.
   1. Salin konfigurasi untuk Docker
      perintah:
      `cp .env.docker.example .env`
   2. Bangun image dan jalankan semua service (web, app, db)
      perintah:
      `docker compose up -d --build`
   3. Pasang dependensi PHP dan atur izin folder
      perintah
      `docker compose exec app composer install`
      `docker compose exec app chmod -R 777 storage bootstrap/cache`
   4. Buat kunci aplikasi dan tautan folder unggahan
      perintah:
      `docker compose exec app php artisan key:generate`
      `docker compose exec app php artisan storage:link`
   5. Bangun aset CSS dan JS (cukup sekali)
      perintah:
      `docker compose run --rm node sh -c "npm ci && npm run build"`
   6. Buat tabel dan isi data awal dari seeder
      perintah:
      `docker compose exec app php artisan migrate --seed`
   7. Buka http://localhost:8080

   Menjalankan Docker di WSL (disarankan untuk Windows agar aplikasi tidak lambat)
   1. Cek WSL 2: di cmd jalankan `wsl --list --verbose`, pastikan ada Ubuntu dengan VERSION 2.
      Jika belum ada, buka cmd sebagai Administrator, jalankan `wsl --install -d Ubuntu`,
      restart laptop, lalu buka Ubuntu dari Start Menu dan buat username dan password.
   2. Di Docker Desktop: Settings > Resources > WSL integration, aktifkan Ubuntu,
      lalu klik Apply & restart.
   3. Buka terminal Ubuntu, lalu clone proyek ke folder WSL:
      `git clone https://github.com/anggiazizah/ProjectGabinceo.git ~/ProjectGabinceo`
      `cd ~/ProjectGabinceo`
   4. Ikuti langkah 1 sampai 7 di atas, semuanya dari terminal Ubuntu ini.

   Perintah yang sering dipakai selama bekerja:
   `docker compose ps` = Melihat status ketiga service (web, app, db). Harus Up. Ini yang pertama dicek kalau halaman error
   `docker compose logs -f web` = Melihat catatan aktivitas web server secara langsung (-f artinya terus mengikuti). Tekan Ctrl + C untuk keluar, container tidak ikut berhenti. Ganti web dengan app untuk log PHP
   `docker compose down` = Mematikan semua container dan menghapusnya. Data database tetap ada karena disimpan di volumeMematikan semua container dan menghapusnya. Data database tetap ada karena disimpan di volume
   `docker compose down -v` = Sama seperti down, tapi juga menghapus volume, jadi seluruh data database hilang. Setelah itu harus migrate --seed lagi
   `docker compose up -d` = Menyalakan kembali setelah down (tanpa --build)

   Database dapat dibuka dari pgAdmin di localhost:5433 (database ProjectGabinceo, user postgres, password rahasia).

   Catatan
   - Registrasi memvalidasi domain email sehingga memerlukan koneksi internet.
   - Folder vendor, node_modules, dan public/build tidak ikut di Git. Langkah composer install dan npm run build yang membuatnya.

7. Daftar Akun Seeder<br>
   Daftar akun seeder dapat dilihat di database/seeders/AkunSeeder.php yang terdiri dari 1 akun untuk masing-masing role, yaitu
   | Role | Email | Password |
   | :------ | :---------------- | :---------- |
   | Admin | admin@gmail.com | password123 |
   | Pembeli | pembeli@gmail.com | password123 |
