<?php
include 'koneksi.php';

if (isset($_POST['kirim_pesan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    $query = "INSERT INTO pesan (nama_pengirim, no_hp, isi_pesan) VALUES ('$nama', '$hp', '$pesan')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Pesan berhasil dikirim! Admin akan segera menghubungi Anda.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>