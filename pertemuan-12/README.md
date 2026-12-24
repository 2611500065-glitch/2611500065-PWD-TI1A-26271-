# Pertemuan 12 – Pemrograman Web Dasar

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pertemuan 12 melanjutkan proyek Pertemuan 11. Pengembangan berfokus pada operasi CREATE untuk menyimpan data formulir ke tabel MySQL menggunakan MySQLi Prepared Statement. Operasi READ dari P11 tetap dipertahankan untuk menampilkan data kontak yang tersimpan.

## B. Tujuan Praktikum

1. Memproses data formulir menggunakan metode POST.
2. Menerapkan validasi sisi peladen, normalisasi, dan pengolahan data formulir.
3. Menyimpan data ke satu tabel menggunakan MySQLi Prepared Statement.
4. Menerapkan pola Post-Redirect-Get (PRG) untuk mencegah pengiriman ulang formulir.
5. Menggunakan flash message berbasis session dan old input ketika proses gagal.
6. Memverifikasi data tersimpan melalui operasi READ P11.

## C. Struktur Database

**Nama Database:** `db_pwd_2611500065`  
**Nama Tabel:** `tbl_kontak_2611500065`

Tabel menggunakan sembilan atribut: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`. Struktur dan data awal disediakan pada `db_pwd_2611500065.sql`.

## D. File Proyek

- `index.php` – Memproses dan memvalidasi formulir, menjalankan INSERT dengan prepared statement, menerapkan PRG, flash message, old input, serta menampilkan data melalui SELECT.
- `koneksi.php` – Menyimpan parameter dan proses koneksi PHP dengan MySQL menggunakan MySQLi.
- `fungsi.php` – Menyediakan fungsi `bersihkan()` dan `tebal()`.
- `style.css` – Mengatur tampilan halaman dan pesan umpan balik.
- `script.js` – Menangani navigasi dan validasi formulir sisi klien.
- `README.md` – Dokumentasi praktikum P12.
- `db_pwd_2611500065.sql` – Ekspor struktur dan data awal basis data dari baseline P11.
- `img/` – Folder gambar profil.

## E. Implementasi P12

1. Mempertahankan koneksi MySQLi dan operasi READ dari P11.
2. Mengambil data formulir menggunakan `$_POST` dan melakukan normalisasi dengan `trim()`.
3. Memvalidasi nama, email, semester, tanggal, jenis pesan, topik minat, program studi, dan isi pesan pada sisi peladen.
4. Menggabungkan pilihan checkbox menjadi satu teks menggunakan `implode()`.
5. Menyiapkan perintah `INSERT` dengan placeholder `?`.
6. Menyiapkan statement menggunakan `mysqli_prepare()` dan mengikat nilai menggunakan `mysqli_stmt_bind_param()`.
7. Menjalankan penyimpanan menggunakan `mysqli_stmt_execute()` dan menutup statement.
8. Menerapkan PRG melalui pengalihan ke `index.php#contact` setelah permintaan POST.
9. Menyimpan status proses dan kesalahan melalui session sebagai flash message.
10. Mempertahankan nilai formulir melalui old input ketika validasi atau penyimpanan gagal.
11. Mengamankan keluaran menggunakan `bersihkan()`/`htmlspecialchars()`.
12. Menampilkan data tersimpan menggunakan operasi READ P11.

## F. Pengujian

Pengujian aktual perlu dilakukan pada komputer lokal:

1. Jalankan Apache dan MySQL melalui Laragon.
2. Pastikan database `db_pwd_2611500065` dan tabel `tbl_kontak_2611500065` tersedia.
3. Akses halaman `pertemuan-12` melalui localhost.
4. Kirim formulir dengan data valid dan periksa pesan berhasil.
5. Periksa apakah data baru muncul pada bagian **Data Kontak dari Basis Data** dan tersimpan pada tabel.
6. Uji data tidak valid dan periksa pesan kesalahan serta nilai formulir yang dipertahankan.
7. Muat ulang halaman setelah pengiriman dan pastikan data tidak terkirim ulang karena pola PRG.

**Catatan hasil pengujian:** Pemeriksaan sintaks PHP telah dilakukan. Pengujian interaksi formulir dan penyimpanan melalui Laragon/MySQL belum dilakukan dalam proses pembuatan ZIP ini. Isi catatan hasil pengujian berdasarkan hasil aktual setelah dicoba.

## G. Batas Pembahasan

Sesuai Modul P12, pembahasan berfokus pada operasi CREATE menggunakan INSERT dan MySQLi Prepared Statement, validasi formulir, PRG, flash message, serta old input. Operasi UPDATE dan DELETE tidak ditambahkan karena menjadi materi pertemuan berikutnya.
