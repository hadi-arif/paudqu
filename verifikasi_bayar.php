<?php
session_start();
include 'koneksi.php';

if (($_SESSION['role'] ?? '') == 'admin' && isset($_GET['id'])) {
    $id_bayar = $_GET['id'];
    mysqli_query($conn, "UPDATE pembayaran SET status_verifikasi = 'Lunas' WHERE id = '$id_bayar'");
    header("Location: dashboard_admin.php");
}
?>