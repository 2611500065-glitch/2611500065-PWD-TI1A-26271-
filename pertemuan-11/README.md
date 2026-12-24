# Pertemuan 11 – Pemrograman Web Dasar

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pertemuan 11 melanjutkan proyek Pertemuan 10 dengan mengintegrasikan PHP dan MySQL menggunakan MySQLi. Pengembangan berfokus pada koneksi basis data, pengambilan data kontak menggunakan perintah SQL `SELECT`, pengolahan hasil kueri sebagai larik PHP, serta penyajian data pada halaman web.

## B. Tujuan Praktikum

1. Mengimplementasikan koneksi PHP dengan MySQL menggunakan MySQLi melalui berkas koneksi yang dapat digunakan kembali.
2. Menjalankan kueri `SELECT` pada satu tabel dan mengambil hasil kueri menggunakan MySQLi.
3. Menyajikan data hasil `SELECT` pada halaman web menggunakan perulangan `foreach`.
4. Menerapkan pengamanan keluaran HTML menggunakan fungsi `bersihkan()` dan `htmlspecialchars()`.
5. Menangani kegagalan koneksi, kegagalan kueri, dan kondisi ketika data kontak tidak tersedia.
6. Memperbarui dokumentasi perkembangan proyek.

## C. Struktur Database

**Nama Database:** `db_pwd_2611500065`  
**Nama Tabel:** `tbl_kontak_2611500065`

Tabel menggunakan sembilan atribut: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, dan `pesan`.

## D. File Proyek

- `index.php` – Halaman utama, menjalankan kueri `SELECT`, mengambil hasil, dan menampilkan data kontak dari basis data.
- `koneksi.php` – Menyimpan parameter dan proses koneksi PHP dengan MySQL menggunakan MySQLi.
- `fungsi.php` – Menyediakan fungsi `bersihkan()` untuk mengamankan keluaran HTML dan fungsi `tebal()` dari baseline P10.
- `style.css` – Mengatur tampilan halaman; dipertahankan dari P10.
- `script.js` – Menangani navigasi dan validasi formulir; dipertahankan dari P10.
- `README.md` – Dokumentasi praktikum P11.
- `db_pwd_2611500065.sql` – Ekspor struktur dan data basis data dari P10.
- `img/` – Folder gambar profil.

## E. Implementasi P11

1. Membuat `koneksi.php` dengan parameter host `localhost`, user `root`, password kosong, dan database `db_pwd_2611500065` sesuai konfigurasi yang tercantum pada baseline proyek.
2. Memuat `fungsi.php` dan `koneksi.php` menggunakan `require_once()` pada `index.php`.
3. Menjalankan `SELECT * FROM tbl_kontak_2611500065` menggunakan `mysqli_query()`.
4. Memeriksa hasil kueri dan menghentikan proses dengan pesan kegagalan jika kueri tidak berhasil.
5. Mengambil setiap baris menggunakan `mysqli_fetch_assoc()` dan menyimpannya ke dalam larik `$dataKontak`.
6. Menampilkan data menggunakan `foreach`, `bersihkan()`, dan `nl2br()` untuk isi pesan.
7. Menampilkan pesan apabila belum ada data kontak.

## F. Pengujian

Lakukan pengujian pada lingkungan lokal:

1. Jalankan layanan Apache dan MySQL melalui Laragon.
2. Pastikan database `db_pwd_2611500065` tersedia.
3. Pastikan tabel `tbl_kontak_2611500065` tersedia dan memiliki sembilan atribut seperti yang tercantum pada bagian C.
4. Akses halaman P11 melalui localhost.
5. Periksa apakah data kontak dari basis data tampil pada halaman.
6. Uji kondisi tabel tanpa data dan pastikan pesan data kosong ditampilkan.
7. Jika terjadi kegagalan, periksa parameter koneksi dan nama database/tabel.

**Catatan hasil pengujian:** Bagian ini perlu diisi berdasarkan hasil pengujian aktual pada komputer mahasiswa. Keberhasilan pengujian, commit, dan push belum dinyatakan sebelum benar-benar dilakukan.

## G. Batas Pembahasan

Sesuai ruang lingkup Modul P11, pertemuan ini berfokus pada koneksi MySQLi dan operasi READ. Penyimpanan data formulir menggunakan `INSERT`, prepared statement, serta operasi `UPDATE` dan `DELETE` tidak ditambahkan pada tahap ini.
