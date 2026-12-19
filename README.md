# KatalogKu — Mini Katalog Produk UMKM

Aplikasi mini katalog untuk menampilkan produk UMKM lokal dan mengelolanya melalui dashboard admin. Dibangun menggunakan Laravel 12, PHP 8.2+, dan MySQL.

## Fitur

### Pengunjung
- Katalog produk aktif dan halaman detail.
- Pencarian nama/deskripsi, filter kategori, filter tag, sorting harga, pagination.
- Filter rentang harga minimum–maksimum (fitur tambahan).
- Form kontak dengan rate limit.

### Admin
- Login/logout berbasis session Laravel.
- Dashboard: total produk, kategori, tag, produk terbaru, pesan belum dibaca.
- CRUD produk, kategori, dan tag.
- Upload thumbnail dan galeri (maksimal 10 gambar per submit); thumbnail lama dihapus saat diganti.
- Daftar pesan dan penandaan pesan sebagai dibaca.
- Statistik jumlah produk per kategori (fitur tambahan).

### Teknis
- Eloquent relationships, eager loading, migration, seeder.
- REST API: `GET /api/items`, `GET /api/items/{slug}` dengan API Resource.
- Rate limiting API dan form kontak.
- Cache daftar katalog dan API; cache dibersihkan saat produk berubah.
- Queue database untuk job notifikasi pesan; retry dan failed_jobs tersedia.
- Feature tests.
- Docker Compose dengan container app, queue, dan MySQL.

## Persyaratan
- PHP 8.2 atau lebih baru dan ekstensi Laravel yang diperlukan.
- Composer 2.
- Node.js dan npm (untuk build asset Vite).
- MySQL 8+ (lokal project sebelumnya menggunakan port 3307).

## Instalasi lokal (XAMPP)

1. Ekstrak project ke folder kerja, misalnya `C:\xampp\htdocs\PPWL-Mini-Katalog`.
2. Buka terminal pada folder project.
3. Install dependency:

   ```bash
   composer install
   npm install
   ```
4. Buat konfigurasi lokal:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
5. Buat database MySQL bernama `ppwl`. Sesuaikan `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=ppwl
   DB_USERNAME=root
   DB_PASSWORD=
   ```
6. Jalankan migration dan data contoh:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```
7. Jalankan aplikasi dan worker (dua terminal):

   ```bash
   php artisan serve --port=8010
   php artisan queue:work database --tries=3
   ```
8. Buka `http://127.0.0.1:8010`.

> Jangan jalankan `migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel.

## Akun admin contoh

Seeder membuat akun berikut untuk lingkungan demo:

- Email: `admin@katalogku.test`
- Password: `Admin12345!`

Ganti password dan jangan gunakan kredensial demo pada server publik.

## Endpoint API

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/items` | Daftar produk aktif (pagination; opsional `?q=`) |
| GET | `/api/items/{slug}` | Detail produk aktif |

API membatasi request melalui limiter `api` (60 request/menit per user/IP). Form kontak dibatasi 3 request/menit per IP.

## Queue, cache, dan failed job

- Queue driver: `database`; tabel `jobs` dan `failed_jobs` dibuat oleh migration Laravel bawaan.
- Worker: `php artisan queue:work database --tries=3`.
- Lihat job gagal: `php artisan queue:failed`.
- Coba ulang: `php artisan queue:retry all`.
- Cache katalog menggunakan key berawalan `catalog.` dan `api.items.`; perubahan produk membersihkan cache agar data publik tidak stale.
- Job `NotifyNewContact` menulis log saat diproses. Matikan worker untuk melihat job tertahan di tabel `jobs`, lalu nyalakan worker kembali.

## Docker Compose

1. Pastikan Docker Desktop berjalan.
2. Salin `.env.example` menjadi `.env`, lalu buat key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Untuk Docker, service database otomatis menggunakan host `db`, port internal `3306`, dan database `ppwl`. Ubah `APP_KEY` pada `.env` menjadi key yang dihasilkan.
4. Jalankan:

   ```bash
   docker compose up -d --build
   docker compose exec app php artisan db:seed --force
   docker compose exec app php artisan storage:link
   ```
5. Buka `http://localhost:8000`.
6. Worker berjalan pada container `queue`. Jika worker mati, job tertahan dan diproses setelah worker hidup kembali.

Untuk production, gunakan HTTPS, password database kuat, `APP_DEBUG=false`, `APP_ENV=production`, secret unik, backup database, serta jalankan `php artisan config:cache`, `route:cache`, dan `view:cache` setelah konfigurasi benar. Atur document root web server ke folder `public`.

## Testing

```bash
php artisan test
```

Feature test mencakup halaman katalog, detail, penyembunyian draft, pencarian, rentang harga, proteksi dashboard, akses dashboard admin, penyimpanan kontak, API, dan pembuatan produk.

## ERD

```mermaid
erDiagram
 USERS { bigint id PK string name string email string password }
 CATEGORIES ||--o{ ITEMS : contains
 ITEMS ||--o{ ITEM_IMAGES : has
 ITEMS ||--o{ ITEM_TAG : tagged
 TAGS ||--o{ ITEM_TAG : labels
 ITEMS }o--|| CATEGORIES : belongs_to
 CATEGORIES { bigint id PK string name string slug }
 ITEMS { bigint id PK bigint category_id FK string name string slug decimal price int stock string status boolean is_featured }
 TAGS { bigint id PK string name string slug }
 ITEM_TAG { bigint item_id FK bigint tag_id FK }
 ITEM_IMAGES { bigint id PK bigint item_id FK string path }
 CONTACTS { bigint id PK string name string email string subject text message boolean is_read }
```

## Video UAS dan pembagian kerja

Lengkapi tautan video serta pembagian kerja anggota kelompok sebelum pengumpulan.

| Anggota | NIM | Fitur yang dikerjakan | File utama |
|---|---|---|---|
| Isi nama anggota | Isi NIM | Isi sesuai kontribusi/commit | Isi file terkait |

## Catatan verifikasi

Source code paket ini disiapkan dari project awal yang dikirim. Jalankan instalasi dependency dan `php artisan test` di komputer pengembang sebelum dianggap siap produksi. File `.env` tidak disertakan.
