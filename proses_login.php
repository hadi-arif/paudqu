<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $email = $_POST['email_telepon'];
    $password = $_POST['password'];

    // Ambil data user berdasarkan email/username
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email_telepon = '$email'");

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Verifikasi Password
        if (password_verify($password, $row['password'])) {
            
            // Simpan Session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['nama_wali'] = $row['nama_wali'];
            $_SESSION['role'] = $row['role']; // Simpan role
            $_SESSION['login'] = true;

            // CEK ROLE & REDIRECT
            if ($row['role'] == 'admin') {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_siswa.php");
            }
            exit;
        }
    }
    
    echo "<script>alert('Username atau Password salah!'); window.location='login.php';</script>";
}
?>