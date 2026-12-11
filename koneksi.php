<?php
$host       = "localhost"; // Pastikan tulisannya tepat "localhost" (huruf kecil semua, tanpa spasi)
$user       = "root";      // Username default XAMPP adalah "root"
$password   = "";          // Password default XAMPP dikosongkan (string kosong)
$database   = "db_paud"; // Ganti dengan nama database Anda di phpMyAdmin

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
