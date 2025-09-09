# Aplikasi POS (Point of Sale) dengan Laravel

Aplikasi ini adalah Sistem Manajemen Stok  berbasis web yang dibangun dengan Laravel.
Tujuan utama aplikasi ini adalah mengelola data produk, kategori, stok barang, serta pencatatan penjualan dan penerimaan barang dengan lebih mudah, cepat, dan terorganisir.

## Instalasi & Setup
```
git clone https://github.com/Tupai568/POS-Point-of-Sale-.git
cd nama-repo
```
<p>perintah ini untuk menginstall proyek dari github</p>

### 1. Instal dependensi
Laravel menggunakan [Composer](https://getcomposer.org/) untuk mengelola dependensinya. Jadi, sebelum menggunakan Laravel, pastikan Anda telah menginstal Composer di komputer Anda.
```
composer install
```

### 2. Setup file .env
Salin file .env.example menjadi .env
```
cp .env.example .env   # Linux / macOS
copy .env.example .env # Windows
```

### 3. Buat kunci aplikasi
```
php artisan key:generate

```

### 4. Konfigurasi database
Edit file .env sesuai database kamu
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=username_database
DB_PASSWORD=password_database
```
seed data dumy untuk login
```
php artisan migrate:fresh --seed
```
[email: admin@gmail.com - password: admin123]

### 5. Install dependencies frontend
```
npm install
npm run dev   # untuk development
# atau npm run build untuk production
```

### 6. Jalankan serve laravel
```
php artisan serve
```

# Screenshots
![Deskripsi Gambar](screenshots/dashboard.png)
![Deskripsi Gambar](screenshots/DataKategori.png)
![Deskripsi Gambar](screenshots/DataProduk.png)
![Deskripsi Gambar](screenshots/PenerimaanBarang.png)
![Deskripsi Gambar](screenshots/PengeluaranBarang.png)
![Deskripsi Gambar](screenshots/LaporanPengeluaranBarang.png)
![Deskripsi Gambar](screenshots/DetailPengeluaranBarang.png)
![Deskripsi Gambar](screenshots/CetakNotaPengeluaran.PNG)
