# Pertemuan 13 – Pemrograman Web Dasar

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pertemuan 13 melanjutkan proyek P12. Materi berfokus pada tahap awal operasi UPDATE, yaitu memilih satu data kontak berdasarkan primary key dan menampilkan data tersebut sebagai nilai awal pada formulir edit. Sesuai batas Modul P13, formulir edit belum menyimpan perubahan.

## B. Struktur Database

- Database: `db_pwd_2611500065`
- Tabel: `tbl_kontak_2611500065`
- Kolom: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`.

File SQL dari P12 dipertahankan sebagai baseline. Ekspor ulang dari phpMyAdmin setelah pengujian P13 agar file SQL memuat data terbaru.

## C. Implementasi P13

1. Mempertahankan fitur CREATE P12 dengan MySQLi Prepared Statement.
2. Mempertahankan fitur READ untuk menampilkan seluruh data kontak.
3. Menambahkan tautan Edit pada setiap record dengan parameter primary key melalui GET.
4. Menerima parameter `id` menggunakan `$_GET` dan memvalidasinya dengan `FILTER_VALIDATE_INT` serta batas minimum 1.
5. Mengambil satu record menggunakan `SELECT * FROM tbl_kontak_2611500065 WHERE id = ?` dengan MySQLi Prepared Statement.
6. Menangani ID tidak valid, data tidak ditemukan, kegagalan menyiapkan statement, dan kegagalan menjalankan query.
7. Mengisi nilai awal seluruh elemen formulir: teks, tanggal, radio, checkbox, select, dan textarea.
8. Memisahkan tampilan mode tambah dan edit. Tombol penyimpanan pada mode edit dinonaktifkan karena proses UPDATE merupakan materi P14.
9. Menyajikan data kontak dalam bentuk kartu responsif.
10. Mempertahankan pengamanan keluaran menggunakan fungsi `bersihkan()`.

## D. File Proyek

- `index.php` – Pemrosesan CREATE/READ P12, penerimaan ID GET, validasi ID, pengambilan satu record, prefill formulir edit, dan tautan Edit.
- `koneksi.php` – Koneksi MySQLi.
- `fungsi.php` – Fungsi pembersihan keluaran HTML.
- `style.css` – Tampilan halaman, mode edit, dan kartu data responsif.
- `script.js` – Navigasi dan validasi formulir tambah sisi klien.
- `db_pwd_2611500065.sql` – Struktur dan data database baseline P12; perlu diekspor ulang setelah pengujian aktual.
- `img/` – Foto profil.

## E. Langkah Pengujian Lokal

1. Jalankan Apache dan MySQL melalui Laragon.
2. Pastikan database `db_pwd_2611500065` dan tabel `tbl_kontak_2611500065` tersedia.
3. Salin folder ini sebagai `pertemuan-13` di dalam direktori proyek Laragon.
4. Buka `http://localhost/2611500065-PWD-TI1A-26271-/pertemuan-13/index.php` (sesuaikan dengan nama folder proyek lokal).
5. Pastikan data kontak tampil dan formulir tambah masih dapat menyimpan data baru.
6. Klik Edit pada salah satu data. Pastikan URL memuat `?id=...#contact` sesuai ID record.
7. Pastikan seluruh nilai record tampil pada formulir edit, termasuk radio, checkbox, select, dan textarea.
8. Uji URL dengan ID tidak valid, misalnya `?id=abc`, `?id=0`, dan ID positif yang tidak ada. Pastikan pesan yang sesuai tampil.
9. Pastikan tombol Simpan Perubahan pada mode edit tidak aktif; jangan menguji penyimpanan UPDATE pada P13.
10. Setelah pengujian, ekspor ulang database dari phpMyAdmin ke `db_pwd_2611500065.sql` agar memuat data terbaru.

## F. Catatan Hasil Pengujian

Status pengujian Laragon/MySQL: **Belum diverifikasi dalam proses pembuatan ZIP ini.**  
Status sintaks PHP: akan diperiksa sebelum arsip diserahkan.  
Hasil pengujian browser, database, ekspor SQL, commit, dan push harus diisi berdasarkan hasil aktual pada komputer lokal.

| Pengujian | Hasil aktual |
|---|---|
| Halaman utama dan READ | Belum diuji pada ZIP ini |
| CREATE P12 | Belum diuji pada ZIP ini |
| Tautan Edit dan parameter GET | Belum diuji pada ZIP ini |
| Validasi ID tidak valid | Belum diuji pada ZIP ini |
| Prefill semua elemen formulir | Belum diuji pada ZIP ini |
| ID tidak ditemukan | Belum diuji pada ZIP ini |

## G. Batas Pembahasan

Sesuai Modul P13, proses validasi perubahan data, penyimpanan menggunakan operasi UPDATE, dan penghapusan menggunakan DELETE belum diterapkan. Materi UPDATE akan dilanjutkan pada P14.
