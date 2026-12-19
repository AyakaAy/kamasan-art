# RANCANGAN DATABASE KAMASAN ART

> **Status:** Rancangan awal untuk didiskusikan dan disepakati bersama tim.
> **Tahap:** Conceptual Data Model (CDM) dan Logical Data Model (LDM), menuju Physical Data Model (PDM).
> **Catatan:** Dokumen ini belum merupakan migration Laravel atau skema database final.

---

## 1. Tujuan Database

Database KAMASAN ART dirancang untuk mendukung kebutuhan sistem website, meliputi:

- Pengelolaan katalog produk seni lukis Kamasan.
- Pengelompokan produk berdasarkan kategori.
- Pemesanan produk Ready Stock dan Pre-Order.
- Penyimpanan informasi pembeli tanpa memerlukan akun.
- Pengelolaan pembayaran transfer manual yang diverifikasi admin.
- Pelacakan perkembangan pesanan menggunakan kode pelacakan.
- Pencatatan riwayat perubahan status pesanan.
- Pengelolaan data produk dan pesanan oleh admin.

## 2. Keputusan Bisnis Sementara

Berikut keputusan bisnis yang menjadi dasar rancangan database:

| Aspek | Keputusan |
|---|---|
| Akun pembeli | Tidak diperlukan. Pembeli mengisi identitas saat checkout. |
| Akun admin | Menggunakan tabel `users` bawaan Laravel. |
| Produk per pesanan | Satu pesanan hanya berisi satu jenis produk. |
| Kuantitas | Satu pesanan dapat berisi beberapa unit produk yang sama, jika disetujui tim. |
| Jenis pesanan | Ready Stock dan Pre-Order. |
| Pembayaran | Transfer manual dan diverifikasi admin melalui komunikasi WhatsApp. |
| Tracking | Tersedia untuk Ready Stock dan Pre-Order. |
| Kode pesanan | Dibuat oleh sistem dan harus unik. |
| Pengurangan stok | Ready Stock dikurangi setelah pembayaran diverifikasi admin. |
| Pre-Order | Tidak menggunakan pengurangan stok Ready Stock. |
| DP Pre-Order | Rancangan awal menggunakan DP 50%, sesuai aturan bisnis proyek. |

### Hal yang Masih Perlu Disepakati

1. Apakah satu pesanan boleh berisi lebih dari satu unit produk yang sama?
2. Apakah bukti transfer hanya dikirim melalui WhatsApp atau perlu diunggah ke website?
3. Apakah harga Pre-Order ditentukan sebelum pembayaran DP?
4. Bagaimana biaya pengiriman dihitung?
5. Apakah tracking cukup menggunakan kode pesanan atau memerlukan verifikasi tambahan?

---

## 3. Entitas dan Tabel Utama

Rancangan awal menggunakan lima tabel utama:

1. `users`
2. `categories`
3. `products`
4. `orders`
5. `order_status_histories`

Tabel `order_items` tidak digunakan untuk sementara karena satu pesanan hanya berisi satu jenis produk.

### 3.1 Tabel `users`

Tabel ini digunakan untuk menyimpan akun admin yang memiliki akses ke dashboard pengelolaan website.

| Kolom | Tipe Data Awal | Aturan | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID admin |
| `name` | VARCHAR(255) | NOT NULL | Nama admin |
| `email` | VARCHAR(255) | UNIQUE, NOT NULL | Email login |
| `password` | VARCHAR(255) | NOT NULL | Password yang telah di-hash |
| `created_at` | TIMESTAMP | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | NULL | Waktu diperbarui |

**Catatan:**
- Tabel ini dapat menggunakan migration bawaan Laravel.
- Laravel mungkin menyediakan kolom tambahan seperti `email_verified_at` dan `remember_token`.
- Pembeli tidak perlu memiliki akun sehingga tidak perlu membuat tabel pengguna khusus pembeli.

### 3.2 Tabel `categories`

Tabel ini menyimpan daftar kategori produk yang digunakan untuk mengelompokkan katalog.

| Kolom | Tipe Data Awal | Aturan | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID kategori |
| `name` | VARCHAR(100) | NOT NULL | Nama kategori |
| `slug` | VARCHAR(120) | UNIQUE, NOT NULL | Identitas URL kategori |
| `created_at` | TIMESTAMP | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | NULL | Waktu diperbarui |

Contoh kategori dapat berupa:
- Lukisan Tradisional
- Pajangan Dinding
- Dekorasi
- Perlengkapan Upacara

Daftar kategori final perlu disesuaikan dengan produk yang benar-benar dimiliki studio.

### 3.3 Tabel `products`

Tabel ini menyimpan seluruh informasi produk yang ditampilkan pada katalog website.

Struktur dikembangkan dari data produk yang sebelumnya berada di `products.php`.

| Kolom | Tipe Data Awal | Aturan | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID produk |
| `category_id` | BIGINT UNSIGNED | FK | Relasi kategori |
| `name` | VARCHAR(150) | NOT NULL | Nama produk |
| `slug` | VARCHAR(180) | UNIQUE, NOT NULL | Identitas URL produk |
| `description` | TEXT | NULL | Deskripsi produk |
| `image` | VARCHAR(255) | NULL | Path gambar utama |
| `size` | VARCHAR(100) | NULL | Ukuran produk |
| `material` | VARCHAR(100) | NULL | Bahan produk |
| `price` | BIGINT UNSIGNED | NULL atau NOT NULL | Harga produk dalam rupiah |
| `order_type` | VARCHAR(30) | NOT NULL | Jenis pesanan |
| `stock` | INT UNSIGNED | NULL atau DEFAULT 0 | Jumlah stok |
| `is_featured` | BOOLEAN | DEFAULT FALSE | Produk unggulan |
| `is_active` | BOOLEAN | DEFAULT TRUE | Status produk |
| `deleted_at` | TIMESTAMP | NULL | Waktu soft delete |
| `created_at` | TIMESTAMP | NULL | Waktu dibuat |
| `updated_at` | TIMESTAMP | NULL | Waktu diperbarui |

**Catatan desain:**

- `price` disimpan menggunakan bilangan bulat rupiah, bukan FLOAT.
- `order_type` memiliki dua jenis, yaitu `ready_stock` dan `pre_order`.
- `stock` digunakan untuk mengelola ketersediaan produk Ready Stock.
- Produk Pre-Order tidak menggunakan stok Ready Stock.
- Untuk harga Pre-Order yang belum tetap, perlu diputuskan apakah `price` boleh NULL atau menjadi harga indikatif.
- `is_featured` digunakan untuk menandai produk unggulan.
- `is_active` digunakan untuk mengatur apakah produk ditampilkan di website.
- `deleted_at` memungkinkan penggunaan Soft Delete agar produk yang pernah dipesan tidak langsung terhapus permanen.

### 3.4 Tabel `orders`

Tabel ini menyimpan transaksi pemesanan dan identitas pembeli.

Karena satu pesanan hanya berisi satu jenis produk, informasi produk dan kuantitas disimpan langsung di tabel `orders`.

| Kolom | Tipe Data Awal | Aturan | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID pesanan |
| `product_id` | BIGINT UNSIGNED | FK, NOT NULL | Produk yang dipesan |
| `order_code` | VARCHAR(40) | UNIQUE, NOT NULL | Kode pelacakan |
| `customer_name` | VARCHAR(150) | NOT NULL | Nama pembeli |
| `whatsapp` | VARCHAR(25) | NOT NULL | Nomor WhatsApp |
| `address` | TEXT | Sesuai metode pengiriman | Alamat pembeli atau lokasi penyerahan |
| `quantity` | INT UNSIGNED | NOT NULL, minimal 1 | Jumlah produk |
| `unit_price` | BIGINT UNSIGNED | NOT NULL | Harga produk saat pemesanan |
| `order_type` | VARCHAR(30) | NOT NULL | Jenis pesanan saat checkout |
| `shipping_method` | VARCHAR(50) | NOT NULL | Metode pengiriman |
| `shipping_cost` | BIGINT UNSIGNED | DEFAULT 0 | Biaya pengiriman |
| `notes` | TEXT | NULL | Catatan pembeli |
| `payment_status` | VARCHAR(30) | NOT NULL | Status pembayaran |
| `order_status` | VARCHAR(40) | NOT NULL | Status proses pesanan |
| `dp_amount` | BIGINT UNSIGNED | NULL atau DEFAULT 0 | Nominal DP |
| `total_amount` | BIGINT UNSIGNED | NOT NULL | Total tagihan |
| `stock_deducted_at` | TIMESTAMP | NULL | Penanda pengurangan stok |
| `created_at` | TIMESTAMP | NULL | Waktu pesanan dibuat |
| `updated_at` | TIMESTAMP | NULL | Waktu pesanan diperbarui |

**Catatan desain:**

1. `order_code` harus memiliki UNIQUE constraint agar tidak terjadi kode pesanan ganda.
2. `unit_price` menyimpan harga produk saat transaksi dibuat. Perubahan harga produk di kemudian hari tidak mengubah harga pesanan lama.
3. `order_type` menyimpan jenis pesanan saat checkout.
4. `quantity` menentukan jumlah unit produk yang dipesan.
5. `dp_amount` digunakan untuk mencatat nominal DP Pre-Order.
6. `total_amount` menyimpan total tagihan yang telah ditetapkan.
7. `stock_deducted_at` menandai bahwa stok telah dikurangi sehingga tidak terjadi pengurangan berulang.

**Catatan tambahan:**

Pertimbangkan menambahkan `product_name` sebagai snapshot nama produk saat transaksi dibuat. Dengan begitu, riwayat transaksi tetap dapat menampilkan nama produk meskipun nama produk di katalog berubah.

Jika harga akhir Pre-Order dapat berbeda dari harga katalog, tim perlu menentukan apakah `total_amount` diperbarui setelah kesepakatan atau membutuhkan kolom `final_price` tersendiri. Hindari menyimpan dua kolom dengan arti yang sama.

### 3.5 Tabel `order_status_histories`

Tabel ini digunakan untuk menyimpan setiap perubahan status pesanan.

Data ini nantinya digunakan untuk menampilkan timeline pada halaman tracking.

| Kolom | Tipe Data Awal | Aturan | Keterangan |
|---|---|---|---|
| `id` | BIGINT UNSIGNED | PK, AUTO INCREMENT | ID riwayat |
| `order_id` | BIGINT UNSIGNED | FK, NOT NULL | Relasi pesanan |
| `user_id` | BIGINT UNSIGNED | FK, NULL | Admin yang mengubah status |
| `status` | VARCHAR(40) | NOT NULL | Status setelah perubahan |
| `note` | TEXT | NULL | Catatan perubahan |
| `created_at` | TIMESTAMP | NOT NULL | Waktu perubahan |

**Catatan:**

- Satu pesanan dapat memiliki banyak riwayat status.
- `user_id` boleh NULL jika perubahan dibuat otomatis oleh sistem.
- Jika perubahan dilakukan admin, ID admin dicatat pada kolom `user_id`.
- Setiap perubahan status harus menghasilkan catatan riwayat baru.

---

## 4. Relasi Antar Tabel

| Relasi | Kardinalitas | Penjelasan |
|---|---|---|
| `categories` â†’ `products` | 1 : N | Satu kategori memiliki banyak produk. |
| `products` â†’ `orders` | 1 : N | Satu produk dapat dipesan berkali-kali. |
| `orders` â†’ `order_status_histories` | 1 : N | Satu pesanan memiliki banyak riwayat status. |
| `users` â†’ `order_status_histories` | 1 : N | Satu admin dapat mengubah status banyak pesanan. |

Pembeli tidak memiliki relasi dengan tabel `users`, karena pembeli tidak diwajibkan melakukan login. Identitas pembeli disimpan langsung di tabel `orders`.

---

## 5. ERD dalam Bentuk Plaintext

```text
+----------------------+
|        USERS         |
+----------------------+
| PK id                |
| name                 |
| email (UNIQUE)       |
| password             |
| created_at           |
| updated_at           |
+----------------------+
          |
          | 1
          |
          | N
+------------------------------+
|    ORDER_STATUS_HISTORIES    |
+------------------------------+
| PK id                        |
| FK order_id                  |
| FK user_id (nullable)        |
| status                       |
| note                         |
| created_at                   |
+------------------------------+
          |
          | N
          |
          | 1
+------------------------------+
|            ORDERS            |
+------------------------------+
| PK id                        |
| FK product_id                |
| order_code (UNIQUE)          |
| customer_name                |
| whatsapp                     |
| address                      |
| quantity                     |
| unit_price                   |
| order_type                   |
| shipping_method              |
| shipping_cost                |
| notes                        |
| payment_status               |
| order_status                 |
| dp_amount                    |
| total_amount                 |
| stock_deducted_at            |
| created_at                   |
| updated_at                   |
+------------------------------+
          |
          | N
          |
          | 1
+------------------------------+
|           PRODUCTS           |
+------------------------------+
| PK id                        |
| FK category_id               |
| name                         |
| slug (UNIQUE)                |
| description                  |
| image                        |
| size                         |
| material                     |
| price                        |
| order_type                   |
| stock                        |
| is_featured                  |
| is_active                    |
| deleted_at                   |
| created_at                   |
| updated_at                   |
+------------------------------+
          |
          | N
          |
          | 1
+------------------------------+
|          CATEGORIES          |
+------------------------------+
| PK id                        |
| name                         |
| slug (UNIQUE)                |
| created_at                   |
| updated_at                   |
+------------------------------+
```

### Penjelasan relasi

- `categories.id` menjadi Primary Key dan direferensikan oleh `products.category_id`.
- `products.id` menjadi Primary Key dan direferensikan oleh `orders.product_id`.
- `orders.id` menjadi Primary Key dan direferensikan oleh `order_status_histories.order_id`.
- `users.id` menjadi Primary Key dan direferensikan oleh `order_status_histories.user_id`.

---

## 6. Gambaran Alur Data

```text
                  ADMIN
                    |
                    v
              +-----------+
              |   USERS   |
              +-----------+
                    |
                    |
          +---------+------------------+
          |                            |
          v                            v
   +--------------+        +-------------------------+
   |  CATEGORIES  |        | ORDER_STATUS_HISTORIES  |
   +--------------+        +-------------------------+
          |                            ^
          v                            |
   +--------------+                    |
   |   PRODUCTS   |                    |
   +--------------+                    |
          |                            |
          | Pembeli memilih produk     |
          v                            |
   +--------------+--------------------+
   |    ORDERS    |
   +--------------+
          |
          +--> Kode pelacakan
          |
          +--> Identitas pembeli
          |
          +--> Detail produk
          |
          +--> Status pembayaran
          |
          +--> Status pesanan
          |
          v
   +----------------+
   | HALAMAN TRACKING|
   +----------------+
          ^
          |
       PEMBELI
     (Tanpa Akun)
```

---

## 7. Alur Pemesanan

### 7.1 Ready Stock

Alur pemesanan Ready Stock:

1. Pembeli memilih produk Ready Stock.
2. Pembeli mengisi formulir pemesanan.
3. Sistem memvalidasi data pembeli dan ketersediaan stok.
4. Sistem menyimpan pesanan dengan status awal, misalnya `pending_confirmation`.
5. Sistem membuat kode pesanan unik.
6. Halaman konfirmasi menampilkan kode pelacakan dan detail pesanan.
7. Pembeli menghubungi studio melalui WhatsApp.
8. Admin mengonfirmasi ketersediaan stok dan menginformasikan pembayaran penuh 100%.
9. Pembeli melakukan transfer.
10. Admin memverifikasi pembayaran.
11. Sistem mengurangi stok satu kali dan mengisi `stock_deducted_at`.
12. Studio melakukan inspeksi kualitas dan pengemasan.
13. Produk diserahkan atau dikirim kepada pembeli.
14. Setiap perubahan status dicatat dalam `order_status_histories`.

**Aturan penting:**

Stok tidak boleh dikurangi hanya karena formulir pemesanan berhasil dikirim.

Pengurangan stok dilakukan setelah pembayaran diverifikasi admin. Saat implementasi, gunakan transaksi database dan `lockForUpdate()` agar dua pesanan bersamaan tidak menghabiskan stok yang sama.

Pastikan pengurangan stok bersifat idempoten agar verifikasi pembayaran berulang tidak mengurangi stok dua kali.

### 7.2 Pre-Order

Alur pemesanan Pre-Order:

1. Pembeli memilih produk Pre-Order.
2. Pembeli mengisi formulir pemesanan.
3. Sistem menyimpan pesanan dan membuat kode pelacakan.
4. Admin menghubungi pembeli melalui WhatsApp.
5. Admin dan pembeli menyepakati detail produk serta harga final.
6. Pembeli membayar DP sesuai kesepakatan, dengan rancangan awal sebesar 50%.
7. Admin memverifikasi pembayaran DP.
8. Studio memulai proses pengerjaan.
9. Admin memperbarui status selama proses pengerjaan.
10. Pembeli melakukan pelunasan sesuai ketentuan.
11. Produk diselesaikan dan diserahkan atau dikirim.
12. Setiap perubahan status dicatat dalam `order_status_histories`.

**Aturan penting:**

Pre-Order tidak mengurangi stok Ready Stock.

Harga final Pre-Order perlu disepakati dan dicatat dengan jelas agar nominal DP dan pelunasan dapat dihitung dengan benar.

---

## 8. Status Pesanan dan Pembayaran

Status pesanan dan status pembayaran harus dipisahkan karena keduanya memiliki fungsi berbeda.

- `order_status` menggambarkan perkembangan proses pesanan.
- `payment_status` menggambarkan kondisi pembayaran.

### 8.1 Contoh Status Pesanan

Daftar berikut merupakan rancangan awal yang perlu disepakati tim.

| Nilai Internal | Label untuk Pembeli | Keterangan |
|---|---|---|
| `pending_confirmation` | Menunggu Konfirmasi Studio | Pesanan baru diterima. |
| `waiting_payment` | Menunggu Pembayaran | Menunggu transfer pembeli. |
| `processing` | Sedang Diproses | Inspeksi atau pengerjaan berlangsung. |
| `ready_to_ship` | Siap Diserahkan/Dikirim | Produk siap diserahkan. |
| `shipped` | Dalam Pengiriman | Produk dikirim melalui kurir. |
| `completed` | Selesai | Pesanan telah diterima atau diselesaikan. |
| `cancelled` | Dibatalkan | Pesanan dibatalkan sesuai kebijakan. |

Ready Stock dan Pre-Order dapat memiliki tahapan tracking yang berbeda.

Timeline harus membedakan:
- Tahapan yang sudah selesai.
- Tahapan yang sedang berlangsung.
- Tahapan yang belum dimulai.

### 8.2 Contoh Status Pembayaran

| Nilai Internal | Label untuk Pembeli | Keterangan |
|---|---|---|
| `unpaid` | Belum Dibayar | Belum ada pembayaran terverifikasi. |
| `awaiting_verification` | Menunggu Verifikasi | Pembayaran menunggu pemeriksaan admin. |
| `dp_paid` | DP Terverifikasi | DP Pre-Order sudah diverifikasi. |
| `paid` | Lunas | Pembayaran penuh sudah diverifikasi. |
| `rejected` | Pembayaran Belum Terverifikasi | Bukti pembayaran perlu diperiksa kembali. |
| `refunded` | Dana Dikembalikan | Jika kebijakan pengembalian dana diterapkan. |

Status final perlu disesuaikan dengan proses pembayaran yang benar-benar digunakan studio.

Nilai status dapat disimpan sebagai VARCHAR dan divalidasi melalui konstanta atau PHP Enum di Laravel.

---

## 9. Kode Pesanan dan Tracking

Kode pelacakan digunakan pembeli untuk melihat perkembangan pesanan tanpa harus membuat akun.

Contoh format:

```text
KM-YYYYMMDD-XXXXXXXX
```

Contoh kode:

```text
KM-20261216-MWG10NBN
```

Ketentuan:

1. Kode dibuat oleh server ketika pesanan berhasil disimpan.
2. Kode harus memiliki UNIQUE constraint di database.
3. Jika terjadi benturan kode, sistem harus membuat kode baru dan mencoba menyimpan kembali.
4. Kode sebaiknya cukup acak dan tidak mudah ditebak.
5. Pembeli tidak diharapkan menghafal kode.
6. Halaman konfirmasi menyediakan tombol salin kode.
7. Halaman konfirmasi dapat menyediakan tombol WhatsApp dengan template pesan otomatis.
8. Pembeli dapat menggunakan kode tersebut untuk membuka halaman tracking.
9. Detail pesanan tidak boleh ditampilkan hanya berdasarkan nomor WhatsApp tanpa mekanisme verifikasi tambahan.

---

## 10. Halaman Konfirmasi dan Dashboard Admin

### 10.1 Halaman Konfirmasi Pembeli

Setelah checkout berhasil, pembeli diarahkan ke halaman konfirmasi yang menampilkan:

- Informasi bahwa pesanan berhasil dibuat.
- Kode pelacakan.
- Tombol salin kode.
- Ringkasan pesanan.
- Nama pembeli.
- Nama produk.
- Jumlah produk.
- Metode pengiriman.
- Total pesanan.
- Status awal pesanan.
- Timeline proses pemesanan.
- Tombol WhatsApp dengan template pesan otomatis.
- Tombol Lacak Pesanan.
- Tombol Kembali ke Beranda.

**Catatan WhatsApp:**

Tombol WhatsApp hanya membuka WhatsApp dengan pesan yang telah diisi secara otomatis. Pesan belum dikirim sampai pembeli menekan tombol kirim.

### 10.2 Dashboard Admin

Admin membutuhkan dashboard untuk melihat dan mengelola pesanan.

Informasi minimal yang perlu ditampilkan:

- Kode pesanan.
- Nama pembeli.
- Nomor WhatsApp.
- Produk yang dipesan.
- Jumlah produk.
- Jenis pesanan.
- Total pembayaran.
- Status pembayaran.
- Status pesanan.
- Waktu pemesanan.

Fitur yang diperlukan:

- Melihat detail pesanan.
- Memverifikasi pembayaran.
- Memperbarui status pesanan.
- Menambahkan catatan perubahan status.
- Melihat riwayat pesanan.

WhatsApp digunakan sebagai sarana komunikasi. Database tetap menjadi pusat penyimpanan data transaksi.

---

## 11. Aturan Integritas Data dan Implementasi

Beberapa aturan penting yang harus diperhatikan ketika database mulai dibangun:

1. Gunakan Foreign Key untuk menjaga hubungan antartabel.
2. `categories.slug` harus UNIQUE.
3. `products.slug` harus UNIQUE.
4. `orders.order_code` harus UNIQUE.
5. Harga disimpan sebagai bilangan bulat rupiah, bukan FLOAT.
6. Validasi kuantitas minimal 1.
7. Validasi ketersediaan stok dilakukan di server.
8. Simpan pembuatan pesanan dan riwayat status awal dalam satu transaksi database.
9. Gunakan transaksi database saat pengurangan stok.
10. Gunakan `lockForUpdate()` untuk mencegah konflik pengurangan stok.
11. Gunakan `stock_deducted_at` untuk mencegah stok dikurangi berulang.
12. Setiap perubahan status harus menghasilkan riwayat baru.
13. Total pembayaran harus dihitung di server.
14. Lindungi dashboard admin dengan autentikasi dan otorisasi.
15. Jangan menghapus produk secara permanen jika masih direferensikan oleh transaksi.

### 11.1 Kebijakan Foreign Key

| Relasi | Saran |
|---|---|
| `categories` â†’ `products` | RESTRICT atau cegah penghapusan kategori yang masih digunakan. |
| `products` â†’ `orders` | RESTRICT; gunakan Soft Delete pada produk. |
| `orders` â†’ `order_status_histories` | Hindari penghapusan permanen jika riwayat dibutuhkan untuk audit. |
| `users` â†’ `order_status_histories` | SET NULL agar riwayat tetap tersimpan jika akun admin dihapus. |

---

## 12. Tabel Tambahan yang Dapat Ditunda

Beberapa tabel belum diperlukan untuk kebutuhan awal, tetapi dapat ditambahkan jika sistem berkembang.

| Tabel | Fungsi | Kapan Dibutuhkan |
|---|---|---|
| `order_items` | Menyimpan beberapa produk dalam satu pesanan. | Jika sistem mendukung keranjang belanja. |
| `payments` | Mencatat pembayaran secara terpisah. | Jika DP dan pelunasan perlu dicatat sebagai transaksi berbeda. |
| `product_images` | Menyimpan banyak gambar produk. | Jika satu produk memiliki galeri foto. |
| `stock_movements` | Mencatat pergerakan stok. | Jika diperlukan audit stok masuk, keluar, dan penyesuaian. |

### Mengapa `order_items` Belum Digunakan?

Karena keputusan sementara tim adalah satu pesanan hanya berisi satu jenis produk.

Dengan demikian, informasi berikut dapat langsung disimpan di tabel `orders`:

- `product_id`
- `quantity`
- `unit_price`

Jika kelak sistem mendukung beberapa jenis produk dalam satu checkout, barulah struktur dapat dikembangkan menggunakan tabel `order_items`.

### Mengapa `payments` Belum Digunakan?

Untuk kebutuhan awal, pembayaran dapat direpresentasikan melalui:

- `payment_status`
- `dp_amount`
- `total_amount`

Namun, jika sistem perlu mencatat DP dan pelunasan sebagai transaksi terpisah, tabel `payments` lebih tepat digunakan.

---

## 13. Index Database

Selain index otomatis dari Primary Key dan Unique Constraint, beberapa index berikut dapat dipertimbangkan:

| Tabel | Kolom | Tujuan |
|---|---|---|
| `products` | `category_id` | Mempercepat filter berdasarkan kategori. |
| `orders` | `product_id` | Mempermudah pencarian pesanan berdasarkan produk. |
| `orders` | `created_at` | Mempermudah pengurutan pesanan terbaru. |
| `orders` | `order_status` | Mempermudah filter status pesanan. |
| `orders` | `payment_status` | Mempermudah filter pembayaran. |
| `order_status_histories` | `(order_id, created_at)` | Mempercepat pengambilan riwayat pesanan. |

Index harus disesuaikan dengan query yang benar-benar digunakan oleh aplikasi.

---

## 14. Urutan Implementasi Database

Urutan pengerjaan yang disarankan:

1. Menyepakati keputusan bisnis yang masih terbuka.
2. Memfinalisasi CDM (entitas dan relasi).
3. Memfinalisasi PDM (tipe data, panjang kolom, PK, FK, UNIQUE, NULL, DEFAULT, dan aturan penghapusan).
4. Membuat migration Laravel.
5. Membuat model Eloquent dan relasinya.
6. Membuat seeder kategori dan produk yang telah disetujui studio.
7. Mengimplementasikan proses checkout dan kode pesanan.
8. Mengimplementasikan dashboard admin.
9. Mengimplementasikan verifikasi pembayaran dan perubahan status.
10. Mengimplementasikan halaman tracking pembeli.
11. Melakukan pengujian Ready Stock dan Pre-Order.

---

## 15. Ringkasan Struktur Database

Rancangan awal database KAMASAN ART menggunakan lima tabel utama.

| No. | Nama Tabel | Fungsi |
|---:|---|---|
| 1 | `users` | Menyimpan akun admin. |
| 2 | `categories` | Menyimpan kategori produk. |
| 3 | `products` | Menyimpan data katalog produk. |
| 4 | `orders` | Menyimpan transaksi dan identitas pembeli. |
| 5 | `order_status_histories` | Menyimpan riwayat perubahan status pesanan. |

### Kesimpulan

Rancangan database ini dibuat dengan mempertimbangkan kebutuhan website KAMASAN ART saat ini. Struktur dibuat sesederhana mungkin, tetapi tetap memperhatikan integritas data, transaksi pemesanan, pembayaran manual, pengelolaan stok, dan pelacakan pesanan.

**Penting:** Dokumen ini masih berupa rancangan awal. Seluruh tipe data, nullable, status, kebijakan stok, dan aturan penghapusan harus ditinjau serta disepakati bersama tim sebelum migration Laravel dibuat.
