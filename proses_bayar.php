<?php
session_start();
include 'koneksi.php';

if (isset($_POST['kirim_bayar'])) {
    $pendaftaran_id = $_POST['pendaftaran_id'];
    $metode = $_POST['metode'];
    
    // Upload Bukti
    $namaFile = $_FILES['bukti_bayar']['name'];

    // Validasi: Pastikan user benar-benar memilih/mengupload file
    if (empty($namaFile)) {
        echo "<script>alert('Gagal: Anda belum memilih file bukti transfer! Silakan pilih file terlebih dahulu.'); window.history.back();</script>";
        exit; // Hentikan eksekusi kode selanjutnya
    }

    $tmpName = $_FILES['bukti_bayar']['tmp_name'];
    $namaBaru = time() . '_bukti_' . $namaFile;
    
    // Pastikan folder 'uploads' ada
    move_uploaded_file($tmpName, 'uploads/' . $namaBaru);

    // Insert ke Database
    $sql = "INSERT INTO pembayaran (pendaftaran_id, metode_pembayaran, bukti_pembayaran, status_verifikasi) 
            VALUES ('$pendaftaran_id', '$metode', '$namaBaru', 'Pending')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Terima kasih! Bukti pembayaran berhasil dikirim.'); window.location='dashboard_siswa.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>