<?php
include 'koneksi.php';

if (isset($_POST['daftar'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email_telepon'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Password dienkripsi agar aman

    // Cek apakah email sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email_telepon = '$email'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('Email/Nomor sudah terdaftar!'); window.location='signup.html';</script>";
    } else {
        // Simpan ke database
        $sql = "INSERT INTO users (nama_wali, email_telepon, password) VALUES ('$nama', '$email', '$password')";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Pendaftaran Berhasil! Silakan Login.'); window.location='login.php';</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>