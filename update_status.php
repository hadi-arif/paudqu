<?php
session_start();
include 'koneksi.php';

// --- FITUR DEBUGGING (Agar pesan error muncul di layar) ---
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 1. Cek Login Admin
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
    die("<h3 style='color:red'>Error: Anda bukan admin. Silakan Login ulang.</h3>");
}

// 2. Cek apakah Parameter ID dan Status ada di Link
if (isset($_GET['id']) && isset($_GET['s'])) {
    
    $id = $_GET['id'];
    $status = $_GET['s']; // 'Diterima' atau 'Ditolak'

    // Tampilkan info apa yang sedang diproses (Hanya muncul jika redirect gagal)
    echo "Sedang memproses ID: " . $id . " menjadi status: " . $status . "<br>";

    // 3. Update Status Pendaftaran
    $query_update = "UPDATE pendaftaran SET status_pendaftaran = '$status' WHERE id = '$id'";
    
    if (mysqli_query($conn, $query_update)) {
        // SUKSES: Kembalikan ke dashboard
        header("Location: dashboard_admin.php?pesan=sukses");
        exit();
    } else {
        // GAGAL SQL: Tampilkan pesan error database
        echo "<h1 style='color:red'>GAGAL UPDATE DATABASE!</h1>";
        echo "Pesan Error: " . mysqli_error($conn);
        echo "<br>Query: " . $query_update;
        echo "<br><a href='dashboard_admin.php'>Kembali</a>";
    }

} else {
    // GAGAL LINK: Parameter tidak lengkap
    echo "<h1 style='color:red'>DATA TIDAK LENGKAP!</h1>";
    echo "Pastikan link tombol memiliki format: update_status.php?id=1&s=Diterima";
    echo "<br><br>";
    echo "Data yang diterima: <pre>";
    print_r($_GET);
    echo "</pre>";
    echo "<br><a href='dashboard_admin.php'>Kembali</a>";
}
?>