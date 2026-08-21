# Technical Test — Programmer Laravel & Filament

**Durasi:** 60–90 menit
**Level:** Junior – Middle
**Stack:** Laravel, Filament, Livewire, Alpine.js, MySQL/MariaDB

See [`prd.md`](./prd.md) for the structured requirements breakdown.

## Studi Kasus

Buat aplikasi sederhana untuk mengelola **Data Produk** dan **Data Customer** menggunakan Laravel dan Filament.

---

## BAGIAN 1 — Database & Laravel

Buat migration dan model untuk:

### 1. Products

| Field      | Type           |
| ---------- | -------------- |
| id         | bigint         |
| code       | string, unique |
| name       | string         |
| price      | decimal        |
| stock      | integer        |
| is_active  | boolean        |
| timestamps |                |

### 2. Customers

| Field      | Type             |
| ---------- | ---------------- |
| id         | bigint           |
| code       | string, unique   |
| name       | string           |
| phone      | string, nullable |
| address    | text, nullable   |
| is_active  | boolean          |
| timestamps |                  |

Buat:

- Migration
- Model
- Seeder minimal 10 data product
- Seeder minimal 5 data customer

---

## BAGIAN 2 — Filament

Buat Filament Resource untuk Product.

Pada halaman list Product, tampilkan:

- Code
- Name
- Price
- Stock
- Status
- Created At

Tambahkan:

- Search berdasarkan Code dan Name
- Filter berdasarkan Status Active/Inactive
- Filter produk dengan stock = 0
- Sorting berdasarkan Name dan Price

Pada form Product:

- Code → wajib diisi dan unique
- Name → wajib diisi
- Price → wajib diisi, numeric, dan view di table column harus **Rp** (tidak boleh IDR)
- Stock → wajib diisi, integer, minimal 0
- Is Active → boolean

---

## BAGIAN 3 — Customer Resource

Buat Filament Resource untuk Customer.

**Form:**

- Code
- Name
- Phone
- Address
- Is Active

**Table:**

- Code
- Name
- Phone
- Status

Tambahkan:

- Search Code dan Name
- Filter Active/Inactive

---

## BAGIAN 4 — Livewire

Buat sebuah komponen Livewire sederhana: **Product Stock**

Tampilkan:

```
Total Product : 10
Total Stock   : 350
Stock Habis   : 2
```

Nilai tersebut harus diambil dari database, bukan ditulis secara hardcode.

Tambahkan tombol **Refresh** yang dapat melakukan refresh data.

---

## BAGIAN 5 — Alpine.js

Pada halaman Product, buat interaksi sederhana menggunakan Alpine.js.

Contoh:

```
[ Show Stock Information ]
Total Stock : 350
Stock Habis : 2
```

Ketika tombol diklik, informasi tersebut:

- muncul jika sebelumnya hidden
- hilang jika diklik kembali

Tidak perlu menggunakan AJAX.

---

## BAGIAN 6 — Business Logic Sederhana

Tambahkan action pada Product: **"Deactivate"**

- Jika stock Product masih lebih dari 0 → _"Product masih memiliki stock. Product tidak dapat dinonaktifkan."_
- Jika stock = 0 → _"Product berhasil dinonaktifkan."_

Status `is_active` harus berubah sesuai kondisi tersebut.

---

## BAGIAN 7 — Pertanyaan Singkat

Jawab dengan singkat.

1. Apa perbedaan `Model::get();` dengan `Model::first();`
2. Apa fungsi `php artisan migrate`
3. Apa fungsi Eloquent Relationship? Berikan contoh sederhana.
4. Apa fungsi Livewire dalam aplikasi Laravel?
5. Apa fungsi Alpine.js?
6. Apa kegunaan Git Branch?
7. Jika aplikasi Laravel menampilkan `SQLSTATE[HY000] [1045] Access denied for user`, apa yang pertama kali Anda periksa?

### Jawaban

1. **`Model::get()` vs `Model::first()`**
   `get()` mengeksekusi query dan mengembalikan seluruh baris hasil sebagai `Collection` (bisa 0, 1, atau banyak record). `first()` mengembalikan hanya satu record pertama yang cocok sebagai instance Model tunggal (atau `null` jika tidak ada), dan secara internal menambahkan `LIMIT 1` sehingga lebih efisien saat hanya butuh satu data.

2. **Fungsi `php artisan migrate`**
   Menjalankan seluruh file migration yang belum dieksekusi di folder `database/migrations`, sehingga struktur skema database (tabel, kolom, index, foreign key) dibuat/diperbarui sesuai definisi migration secara konsisten dan terversi, tanpa perlu membuat tabel secara manual lewat SQL.

3. **Fungsi Eloquent Relationship**
   Digunakan untuk mendefinisikan dan mengakses relasi antar tabel (one-to-one, one-to-many, many-to-many, dsb) langsung lewat method di Model, sehingga query join menjadi lebih ekspresif dan mudah dibaca. Contoh sederhana:

    ```php
    // Product.php
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Category.php
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // penggunaan
    $product->category->name;      // ambil nama kategori dari sebuah produk
    $category->products;           // ambil semua produk dalam kategori tersebut
    ```

4. **Fungsi Livewire dalam aplikasi Laravel**
   Livewire memungkinkan pembuatan komponen UI yang interaktif dan reaktif menggunakan PHP di sisi server, tanpa perlu menulis JavaScript/AJAX manual. Perubahan state di server otomatis merender ulang bagian HTML yang relevan lewat request AJAX yang di-handle otomatis oleh Livewire, cocok untuk fitur seperti live search, form dinamis, atau widget yang butuh update data seperti komponen "Product Stock".

5. **Fungsi Alpine.js**
   Alpine.js adalah library JavaScript ringan untuk menambahkan interaktivitas sederhana langsung di HTML (mirip Vue versi minimal), seperti toggle show/hide, dropdown, modal, atau tab, tanpa perlu build tools atau framework JS yang berat. Cocok untuk interaksi UI murni di sisi client yang tidak memerlukan komunikasi ke server.

6. **Kegunaan Git Branch**
   Branch memungkinkan pengembangan fitur, perbaikan bug, atau eksperimen dilakukan secara terpisah dari kode utama (misalnya `main`/`master`), sehingga beberapa developer bisa bekerja paralel tanpa saling menimpa perubahan. Branch juga memudahkan proses code review lewat pull request dan menjaga branch utama tetap stabil sebelum perubahan digabungkan (merge).

7. **`SQLSTATE[HY000] [1045] Access denied for user`**
   Yang pertama kali diperiksa adalah konfigurasi koneksi database di file `.env` — khususnya `DB_USERNAME`, `DB_PASSWORD`, `DB_HOST`, dan `DB_DATABASE` — untuk memastikan kredensialnya benar dan sesuai dengan user yang terdaftar di MySQL/MariaDB, lalu pastikan juga `php artisan config:clear` sudah dijalankan (karena Laravel bisa meng-cache config lama) dan user tersebut punya privilege ke database yang dituju.

---

## BONUS

Jika masih memiliki waktu, tambahkan:

**Product Category**

Buat: `categories` — `id`, `name`

Relasi: `Category 1 ---- * Product`

Kemudian tampilkan Category pada Product Resource menggunakan Select.

---

_Selamat mengerjakan. Kandidat tidak wajib menyelesaikan seluruh soal — kerjakan sesuai waktu yang tersedia dan fokus pada kualitas struktur kode._
