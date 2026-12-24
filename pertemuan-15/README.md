# Pertemuan 15 – Pemrograman Web Dasar (DELETE)

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pertemuan 15 melanjutkan aplikasi P14 dengan menambahkan operasi DELETE pada satu tabel. Operasi penghapusan dilakukan melalui formulir POST setelah konfirmasi pengguna, menggunakan validasi primary key dan MySQLi Prepared Statement. Operasi CREATE, READ, dan UPDATE dari P14 tetap dipertahankan.

## B. Struktur Database

- Database: `db_pwd_2611500065`
- Tabel: `tbl_kontak_2611500065`
- Primary key: `id`
- Kolom: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`.
- Berkas SQL: `db_pwd_2611500065.sql` (salinan baseline P14; ekspor ulang dari phpMyAdmin setelah pengujian P15 agar memuat data terbaru).

Tidak ada database, tabel, atau kolom baru yang ditambahkan pada P15.

## C. Implementasi P15

1. Mempertahankan fitur CREATE, READ, dan UPDATE dari P14.
2. Menambahkan aksi formulir `hapus` ke daftar aksi POST yang diizinkan.
3. Memvalidasi primary key dari `$_POST["id"]` menggunakan `FILTER_VALIDATE_INT` dengan nilai minimum 1.
4. Menjalankan `DELETE` menggunakan MySQLi Prepared Statement dengan kondisi `WHERE id = ?`.
5. Mengikat primary key menggunakan tipe integer (`i`).
6. Memeriksa hasil penghapusan menggunakan `mysqli_stmt_affected_rows()`.
7. Menyimpan pesan berhasil atau gagal melalui session.
8. Menerapkan Post-Redirect-Get (PRG) dengan pengalihan ke `index.php#contact`.
9. Menambahkan formulir DELETE dengan metode POST pada setiap kartu data.
10. Menggunakan JavaScript `confirm()` untuk meminta konfirmasi sebelum formulir dikirim.
11. Menambahkan CSS agar tombol Edit dan Delete tampil sejajar.

## D. File Proyek

- `index.php` – Profil mahasiswa, CREATE, READ, UPDATE, DELETE, validasi, dan flash message.
- `koneksi.php` – Koneksi MySQLi.
- `fungsi.php` – Fungsi pembersihan keluaran HTML.
- `style.css` – Tampilan halaman, kartu data, dan tombol Edit/Delete.
- `script.js` – Navigasi dan validasi sisi klien.
- `db_pwd_2611500065.sql` – Ekspor database baseline P14; perlu diperbarui setelah pengujian lokal P15.
- `img/foto-profil.jpg` – Foto profil.

## E. Langkah Pengujian Lokal

1. Pastikan Apache dan MySQL aktif melalui Laragon.
2. Pastikan database `db_pwd_2611500065` dan tabel `tbl_kontak_2611500065` tersedia.
3. Jika database belum tersedia, impor berkas SQL melalui phpMyAdmin. Jangan mengimpor ulang jika database sudah berisi data praktikum yang harus dipertahankan.
4. Letakkan folder ini sebagai `pertemuan-15` di direktori proyek Laragon.
5. Buka `http://localhost/2611500065-PWD-TI1A-26271-/pertemuan-15/index.php` (sesuaikan nama folder proyek lokal).
6. Pastikan profil dan daftar data kontak tampil.
7. Uji CREATE dengan menambahkan satu data, lalu pastikan data muncul pada daftar.
8. Uji UPDATE dengan memilih Edit, mengubah data, lalu menyimpan perubahan.
9. Pilih Delete pada salah satu data dan tekan Cancel. Pastikan data tetap ada.
10. Pilih Delete pada data uji lain dan tekan OK. Pastikan pesan `Data berhasil dihapus.` muncul dan record tidak lagi tampil.
11. Muat ulang halaman untuk memastikan record yang dihapus tetap tidak muncul.
12. Periksa penanganan ID tidak valid atau ID yang tidak ditemukan. Pastikan aplikasi tidak menampilkan pesan keberhasilan.
13. Setelah pengujian, ekspor ulang database melalui phpMyAdmin ke `db_pwd_2611500065.sql` agar berisi struktur dan data terbaru.

## F. Catatan Hasil Pemeriksaan

Pemeriksaan sintaks PHP dilakukan saat pembuatan paket. Pengujian melalui Laragon, browser, dan MySQL belum dilakukan dari lingkungan ini. Isi tabel dan hasil pengujian aktual perlu diperiksa pada komputer lokal sebelum dikumpulkan.

| Pemeriksaan | Hasil |
|---|---|
| Sintaks `index.php` | Diperiksa saat pembuatan paket |
| Sintaks `koneksi.php` | Diperiksa saat pembuatan paket |
| CREATE, READ, dan UPDATE | Belum diuji pada paket ini |
| Konfirmasi pembatalan DELETE | Belum diuji pada paket ini |
| DELETE dan pesan flash | Belum diuji pada paket ini |
| Persistensi setelah muat ulang | Belum diuji pada paket ini |
| Ekspor database terbaru | Perlu dilakukan setelah pengujian lokal |
| Git commit dan push | Dilakukan pada repositori lokal |

## G. Batas Pembahasan

Sesuai Modul P15, pengembangan berfokus pada integrasi CRUD untuk satu tabel. Pengelolaan data lebih dari satu tabel tidak termasuk dalam pembahasan pertemuan ini.
