<?php
include 'koneksi.php';

// 1. Password yang diinginkan
$password_asli = "admin123";

// 2. Enkripsi password menggunakan sistem komputer Anda sendiri
$password_hash = password_hash($password_asli, PASSWORD_DEFAULT);

// 3. Hapus admin lama (jika ada) agar tidak duplikat
mysqli_query($conn, "DELETE FROM users WHERE email_telepon = 'admin'");

// 4. Masukkan Admin Baru dengan password yang sudah benar
$sql = "INSERT INTO users (nama_wali, email_telepon, password, role) 
        VALUES ('Administrator Sekolah', 'admin', '$password_hash', 'admin')";

if (mysqli_query($conn, $sql)) {
    echo "<h1>SUKSES! ✅</h1>";
    echo "<p>Akun Admin berhasil di-reset.</p>";
    echo "<ul>
            <li>Username: <b>admin</b></li>
            <li>Password: <b>admin123</b></li>
          </ul>";
    echo "<a href='login.php'>Klik disini untuk Login Admin</a>";
} else {
    echo "Gagal: " . mysqli_error($conn);
}
?>