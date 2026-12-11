<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['login'])) { header("Location: login.php"); exit; }

if (isset($_POST['kirim'])) {
    
    // 1. Ambil Data
    $user_id = $_SESSION['user_id'];
    $pilihan_kelas = mysqli_real_escape_string($conn, $_POST['pilihan_kelas']);
    $nama_anak = mysqli_real_escape_string($conn, $_POST['nama_anak']);
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir = $_POST['tgl_lahir'];
    $jk = $_POST['jenis_kelamin'];
    $nama_ayah = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
    $pkj_ayah = mysqli_real_escape_string($conn, $_POST['pkj_ayah']);
    $nama_ibu = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $pkj_ibu = mysqli_real_escape_string($conn, $_POST['pkj_ibu']);
    $kontak = mysqli_real_escape_string($conn, $_POST['kontak']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    // --- UPDATE LOGIKA TAHUN AJARAN ---
    // Agar sesuai dengan Dashboard Admin yang dimulai dari 2026/2027
    // Siapapun yang daftar di tahun ini (2026), masuk ke periode 2026/2027
    $ta = date('Y') . "/" . (date('Y') + 1); 
    // ----------------------------------

    // Upload File
    function uploadFile($inputName) {
        $namaFile = $_FILES[$inputName]['name'];
        $tmpName = $_FILES[$inputName]['tmp_name'];
        $namaBaru = time() . '_' . $namaFile; 
        move_uploaded_file($tmpName, 'uploads/' . $namaBaru);
        return $namaBaru;
    }

    $file_kk = uploadFile('file_kk');
    $file_akta = uploadFile('file_akta');
    $file_foto = uploadFile('file_foto');

    // 2. Simpan ke Database
    $sql = "INSERT INTO pendaftaran 
            (user_id, pilihan_kelas, nama_lengkap_anak, tempat_lahir, tanggal_lahir, jenis_kelamin, 
             nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, nomor_kontak, alamat_rumah,
             file_kk, file_akta, file_foto, status_pendaftaran, tahun_ajaran)
            VALUES 
            ('$user_id', '$pilihan_kelas', '$nama_anak', '$tempat_lahir', '$tgl_lahir', '$jk', 
             '$nama_ayah', '$pkj_ayah', '$nama_ibu', '$pkj_ibu', '$kontak', '$alamat',
             '$file_kk', '$file_akta', '$file_foto', 'Pending', '$ta')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Pendaftaran Berhasil! Data Anda masuk ke Tahun Ajaran $ta'); window.location = 'dashboard_siswa.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>