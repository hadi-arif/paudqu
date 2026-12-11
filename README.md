# PAUDqu 🌟

Website pendaftaran siswa baru untuk PAUD

Orang tua bisa mendaftarkan anak dari rumah: isi formulir, unggah dokumen, lalu pantau statusnya. Pihak sekolah tinggal membuka dashboard admin untuk memeriksa data, menerima atau menolak pendaftar, dan mengecek bukti pembayaran.

## Fitur

**Untuk orang tua / wali murid**

- Membuat akun, lalu masuk dengan email atau nomor HP.
- Mengisi formulir pendaftaran anak (data anak, data orang tua, dan unggah KK, akta, serta pas foto).
- Memantau tahapan pendaftaran: *Isi Form → Verifikasi → Pembayaran → Selesai*.
- Membayar daftar ulang lewat Virtual Account, lalu mengunggah bukti transfer.
- Mencetak surat penerimaan setelah semuanya selesai.

**Untuk admin sekolah**

- Melihat semua pendaftar, lengkap dengan pencarian dan filter status.
- Menerima atau menolak pendaftar, serta mengedit atau menghapus data siswa.
- Memeriksa bukti pembayaran dan menandainya lunas.
- Membaca pesan yang masuk dari halaman utama dan membalasnya lewat WhatsApp.
- Membuat laporan peserta didik baru per tahun ajaran, siap dicetak.
- Mengatur nama sekolah, logo, alamat, kepala sekolah, dan isi kop surat.

## Teknologi yang dipakai

- PHP (tanpa framework) dan MySQL / MariaDB
- Tailwind CSS (lewat CDN) dan Font Awesome
- Sedikit JavaScript biasa untuk animasi dan interaksi
- Font Baloo 2 dan Nunito dari Google Fonts

Karena memakai CDN, komputer perlu terhubung ke internet saat membuka website agar tampilan dan font muncul dengan benar.

## Cara menjalankan di komputer sendiri

Cara paling mudah adalah memakai [XAMPP](https://www.apachefriends.org/).

**1. Taruh proyek di folder htdocs**

Unduh proyek ini (tombol hijau **Code → Download ZIP**, atau `git clone`), lalu letakkan di:

```
C:\xampp\htdocs\paudqu
```

**2. Nyalakan Apache dan MySQL**

Buka XAMPP Control Panel, lalu klik **Start** pada Apache dan MySQL.

**3. Impor database**

1. Buka `http://localhost/phpmyadmin`.
2. Klik tab **Impor**.
3. Pilih file `pauDB.sql` dari folder proyek, lalu klik **Kirim**.

Database `db_paud` akan terbuat otomatis. File ini aman diimpor berulang kali, dan tidak akan menghapus data yang sudah ada.

**4. Buat akun admin**

Buka alamat ini satu kali di browser:

```
http://localhost/paudqu/reset_admin.php
```

Akun admin akan dibuat dengan data berikut:

| Isian | Nilai |
|---|---|
| Email / Nomor Telepon | `admin` |
| Password | `admin123` |

Setelah itu, **hapus file `reset_admin.php`** dan segera ganti password lewat menu **Pengaturan** di dashboard admin.

**5. Selesai! Buka websitenya**

```
http://localhost/paudqu/
```

Kalau nama folder proyekmu berbeda, sesuaikan bagian `paudqu` pada alamat di atas.

## Isi folder

```
paudqu/
├── index.php              Halaman utama
├── login.php, signup.html Masuk dan buat akun
├── dashboard_siswa.php    Dashboard wali murid
├── dashboard_admin.php    Dashboard admin
├── form_*.php             Formulir pendaftaran, pembayaran, dan edit siswa
├── proses_*.php           Pemroses data dari form
├── cetak_bukti.php        Surat penerimaan siswa
├── koneksi.php            Pengaturan koneksi database
├── pauDB.sql              Struktur database
├── assets/                CSS, JavaScript, dan gambar dekorasi
├── images/                Foto untuk halaman utama
└── uploads/               Tempat file unggahan (tidak ikut ke GitHub)
```

## Pengaturan koneksi database

Bawaannya cocok untuk XAMPP (user `root`, tanpa password). Kalau database kamu memakai pengaturan lain, ubah di `koneksi.php`.

## Catatan penting sebelum dipakai sungguhan

Proyek ini cocok untuk belajar, demo, dan dijalankan di jaringan lokal. Kalau mau dipasang online untuk umum, perhatikan hal-hal berikut:

- Hapus `reset_admin.php` dan ganti password admin.
- Sebagian file `proses_*.php` masih memasukkan input langsung ke query SQL. Ubah ke *prepared statement* agar aman dari SQL injection.
- Folder `uploads/` berisi dokumen pribadi (KK, akta, foto anak). Jangan diunggah ke GitHub dan jangan dibuat bisa diakses publik tanpa kontrol.


## Masalah yang sering muncul

| Gejala | Penyebab dan solusi |
|---|---|
| Muncul "Not Found" | Alamat tidak sesuai nama folder di `htdocs`. Cek lagi lokasi folder proyek. |
| Muncul "Connection refused" | MySQL belum menyala di XAMPP. |
| Muncul "Unknown database db_paud" | Database belum diimpor. Ulangi langkah 3. |
| Tampilan berantakan atau font tidak muncul | Komputer tidak terhubung ke internet (CDN tidak termuat). |
| Gagal mengunggah file | Pastikan folder `uploads/` ada dan bisa ditulis. |

