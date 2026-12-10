# 📚 LnT Back-End Development: Project Kelas (BE 38)

Repository ini berisi **project Laravel yang dipakai di kelas**. Kode di sini akan di-update setiap selesai sesi, jadi kalau kamu ketinggalan materi, kamu bisa mengejar dari sini.

| Sesi | Materi | Halaman |
|---|---|---|
| Sesi 2 | Bootstrap & Blade Template | `/latihan`, `/`, `/about`, `/contact` |
| Sesi 4 *(di-upload setelah kelas)* | HTTP Methods & CRUD (Create, Read) | `/items`, `/items/create` |

> Kode tiap sesi juga ditandai dengan **tag** (misalnya `sesi-2`, `sesi-4`). Lihat di tab **Tags** / **Releases** di GitHub.

---

## 🚀 Cara Mulai (sekali saja)

### 1. Bikin repo milikmu sendiri
Klik tombol hijau **"Use this template" → "Create a new repository"** di bagian atas halaman ini.
- **Repository name:** bebas, misalnya `lnt-backend-namakamu`
- Pilih **Public**
- Klik **Create repository**

Sekarang kamu punya repo sendiri yang isinya sama dengan project kelas.

### 2. Download (clone) repo milikmu ke laptop
Di repo milikmu, klik tombol hijau **Code** → copy link HTTPS-nya. Lalu buka terminal:
```bash
cd Documents
git clone LINK_REPO_KAMU
cd NAMA_REPO_KAMU
```

### 3. Setup project Laravel (4 perintah)
Folder `vendor/` dan file `.env` **sengaja tidak ikut di GitHub**:
- `vendor/` berisi ribuan file library, terlalu berat, dan bisa di-download ulang.
- `.env` berisi pengaturan rahasia (password database, dll.).

Jadi setelah clone, jalankan ini satu per satu:
```bash
composer install
```
```bash
cp .env.example .env
```
*(Windows CMD: `copy .env.example .env`)*
```bash
php artisan key:generate
```
```bash
php artisan migrate
```
Kalau muncul pertanyaan *"Would you like to create it?"*, pilih **Yes** (tekan Enter).

### 4. Jalankan
```bash
php artisan serve
```
Buka **http://127.0.0.1:8000** 🎉

---

## 🔁 Setiap Selesai Kelas: Simpan ke GitHub

Biasakan upload hasil kerjamu setiap selesai kelas, cukup 3 perintah:
```bash
git add .
git commit -m "Sesi 4: Create & Read inventory"
git push
```
Ganti tulisan di dalam tanda kutip sesuai yang kamu kerjakan.

> Belum terbiasa pakai terminal? Kamu bisa pakai aplikasi **[GitHub Desktop](https://desktop.github.com/)**. Caranya pakai klik, lebih gampang untuk pemula.

---

## 🆘 Ketinggalan Materi?

Buka repo kelas ini, lihat file yang sudah di-update (misalnya `routes/web.php` atau isi folder `resources/views/`), lalu bandingkan dengan punyamu. Kalau mau lihat kode persis di akhir sesi tertentu, pilih **tag**-nya (misalnya `sesi-2`) di menu cabang (*branch*) GitHub.

## ❓ Error yang Sering Muncul

| Error | Solusi |
|---|---|
| `vendor/autoload.php: No such file` | Belum `composer install` |
| `No application encryption key has been specified` | Belum `php artisan key:generate` |
| `could not find driver` / `no such table: sessions` | Belum `php artisan migrate`. Kalau masih error, di `.env` ganti `SESSION_DRIVER=file` |
| `'composer' is not recognized` | Composer belum ter-install, install dari getcomposer.org |
| `Failed to listen on 127.0.0.1:8000` | Server lain masih jalan, pakai `php artisan serve --port=8001` |
