# Pertemuan 14 – Pemrograman Web Dasar (UPDATE II)

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pertemuan 14 melanjutkan artefak P13. Pengembangan berfokus pada pemrosesan formulir edit melalui POST, validasi dan normalisasi masukan di sisi peladen, penyimpanan perubahan menggunakan MySQLi Prepared Statement (UPDATE), pola Post-Redirect-Get (PRG), flash message berbasis session, serta pemertahanan old input ketika proses gagal.

## B. Struktur Database

- Database: `db_pwd_2611500065`
- Tabel: `tbl_kontak_2611500065`
- Kolom: `id`, `nama`, `email`, `semester`, `tanggal`, `jenis_pesan`, `minat`, `prodi`, `pesan`.
- Berkas SQL: `db_pwd_2611500065.sql` (salinan baseline P13; ekspor ulang dari phpMyAdmin setelah pengujian lokal P14 agar berisi data terbaru).

## C. Implementasi P14

1. Mempertahankan profil mahasiswa, navigasi, CREATE P12, READ, serta pemilihan record dan prefill formulir edit P13.
2. Memisahkan aksi formulir melalui hidden input `aksi` dengan nilai `tambah` atau `update`.
3. Mengirim primary key melalui hidden input `id` pada formulir edit.
4. Memvalidasi aksi formulir dan primary key positif menggunakan `FILTER_VALIDATE_INT`.
5. Memvalidasi nama, email, semester, tanggal kalender, jenis pesan, pilihan minat, program studi, dan pesan di sisi peladen.
6. Memeriksa keberadaan record sebelum menjalankan UPDATE.
7. Menyimpan perubahan dengan MySQLi Prepared Statement dan kondisi `WHERE id = ?`.
8. Mempertahankan CREATE menggunakan MySQLi Prepared Statement.
9. Menerapkan PRG dan flash message berbasis session setelah CREATE/UPDATE.
10. Mempertahankan nilai masukan terakhir melalui `old_input` ketika validasi atau UPDATE gagal.
11. Mempertahankan daftar data READ sebagai verifikasi hasil perubahan.
12. Menjaga keluaran HTML melalui fungsi `bersihkan()`.

## D. File Proyek

- `index.php` – Profil, CREATE, READ, pemilihan data, formulir edit, validasi POST, dan UPDATE.
- `koneksi.php` – Koneksi MySQLi ke database praktikum.
- `fungsi.php` – Fungsi pembersihan keluaran HTML.
- `style.css` – Tampilan halaman, formulir, dan kartu data.
- `script.js` – Navigasi dan validasi sisi klien untuk formulir tambah.
- `db_pwd_2611500065.sql` – Ekspor database baseline P13; perlu diperbarui dari database lokal setelah pengujian.
- `img/foto-profil.jpg` – Foto profil.

## E. Langkah Pengujian Lokal

1. Pastikan Apache dan MySQL aktif melalui Laragon.
2. Pastikan database `db_pwd_2611500065` dan tabel `tbl_kontak_2611500065` tersedia.
3. Salin folder ini sebagai `pertemuan-14` di direktori proyek Laragon.
4. Buka `http://localhost/2611500065-PWD-TI1A-26271-/pertemuan-14/index.php` (sesuaikan nama folder proyek lokal).
5. Pastikan daftar data tampil dan formulir tambah tetap dapat menyimpan data baru.
6. Klik Edit pada salah satu record, ubah beberapa nilai, lalu klik Simpan Perubahan.
7. Pastikan muncul pesan berhasil dan perubahan tampil pada daftar READ.
8. Uji validasi dengan nama terlalu pendek, email tidak valid, semester di luar 1–14, tanggal tidak valid, jenis pesan/minat/program studi tidak valid, dan pesan kosong atau terlalu panjang.
9. Pastikan nilai yang sudah dimasukkan tetap tampil kembali pada formulir edit ketika validasi gagal.
10. Uji ID tidak valid atau record yang tidak tersedia. Pastikan proses UPDATE tidak dijalankan.
11. Ekspor ulang database melalui phpMyAdmin ke `db_pwd_2611500065.sql` setelah pengujian agar ekspor memuat data terbaru.

## F. Catatan Hasil Pengujian

Pemeriksaan sintaks PHP dilakukan saat pembuatan paket. Pengujian browser, Laragon, MySQL, validasi interaksi, perubahan data aktual, ekspor database, serta Git push harus dicatat setelah dilakukan pada komputer lokal. Tidak ada hasil pengujian lokal yang dinyatakan berhasil sebelum benar-benar dijalankan.

| Pengujian | Hasil aktual |
|---|---|
| Sintaks `index.php` | Akan diverifikasi saat pembuatan paket |
| Halaman utama dan READ | Belum diuji pada paket ini |
| CREATE P12 | Belum diuji pada paket ini |
| Form Edit dan pengiriman POST | Belum diuji pada paket ini |
| Validasi sisi peladen | Belum diuji pada paket ini |
| UPDATE dan verifikasi READ | Belum diuji pada paket ini |
| Old input saat gagal | Belum diuji pada paket ini |

## G. Batas Pembahasan

Sesuai Modul P14, pengembangan mencakup validasi dan penyimpanan perubahan melalui UPDATE. Operasi DELETE dan integrasi seluruh siklus CRUD belum ditambahkan karena berada di luar ruang lingkup pertemuan ini.
