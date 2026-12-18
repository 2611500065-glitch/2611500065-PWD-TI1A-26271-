# Pertemuan 10 – Pemrograman Web Dasar

**Nama:** Aldi  
**NIM:** 2611500065  
**Kelas:** GB1J  
**Mata Kuliah:** Pemrograman Web Dasar

## A. Deskripsi

Pada pertemuan 10 ini dilakukan pengembangan aplikasi web menggunakan PHP dan MySQL. Materi berfokus pada pembuatan basis data, tabel MySQL, serta proses penyimpanan data dari formulir Kontak ke dalam database.

## B. Tujuan Praktikum

1. Memahami pembuatan database menggunakan MySQL.
2. Membuat tabel untuk menyimpan data formulir Kontak.
3. Menghubungkan aplikasi PHP dengan database MySQL.
4. Menyimpan data formulir menggunakan perintah SQL.
5. Menampilkan data yang tersimpan di dalam database.

## C. Analisis Kebutuhan Data

Berdasarkan formulir Kontak pada pertemuan sebelumnya, terdapat delapan data yang digunakan:

| No. | Data | Atribut |
|---|---|---|
| 1 | Nama lengkap | nama |
| 2 | Email | email |
| 3 | Semester | semester |
| 4 | Tanggal kunjungan | tanggal |
| 5 | Jenis pesan | jenis_pesan |
| 6 | Topik diminati | minat |
| 7 | Program studi | prodi |
| 8 | Pesan | pesan |

Field minat menggunakan checkbox sehingga pengguna dapat memilih lebih dari satu pilihan. Data pilihan tersebut digabungkan menjadi teks sebelum disimpan ke database.

## D. Struktur Database MySQL

**Nama Database:** `db_pwd_2611500065`

**Nama Tabel:** `tbl_kontak_2611500065`

| No. | Atribut | Tipe Data |
|---|---|---|
| 1 | id | INT |
| 2 | nama | VARCHAR(50) |
| 3 | email | VARCHAR(255) |
| 4 | semester | TINYINT |
| 5 | tanggal | DATE |
| 6 | jenis_pesan | VARCHAR(20) |
| 7 | minat | VARCHAR(50) |
| 8 | prodi | VARCHAR(2) |
| 9 | pesan | VARCHAR(300) |

## E. File Proyek

- `index.php` – Halaman utama aplikasi.
- `fungsi.php` – Menyimpan fungsi PHP.
- `style.css` – Mengatur tampilan halaman.
- `script.js` – Menangani fungsi JavaScript.
- `image.png` – Gambar pendukung.
- `img/` – Folder penyimpanan gambar.
- `db_pwd_2611500065.sql` – File database hasil export MySQL.

## F. Pengujian Database

Pengujian dilakukan menggunakan MySQL Workbench dengan tahapan:

1. Membuat database `db_pwd_2611500065`.
2. Membuat tabel `tbl_kontak_2611500065`.
3. Memasukkan data menggunakan perintah `INSERT INTO`.
4. Menampilkan data menggunakan perintah `SELECT`.
5. Memastikan data berhasil tersimpan di dalam tabel.

Hasil pengujian menunjukkan bahwa data berhasil dimasukkan dan ditampilkan melalui MySQL Workbench.

## G. Kesimpulan

Pada praktikum pertemuan 10 ini, telah dilakukan pembuatan database dan tabel MySQL untuk menyimpan data formulir Kontak. Proses memasukkan dan menampilkan data berhasil dilakukan menggunakan perintah SQL. Selain itu, database telah berhasil diekspor ke dalam file SQL sebagai cadangan dan dokumentasi hasil praktikum.