<?php
session_start();
include 'koneksi.php';

if(($_SESSION['role'] ?? '') != 'admin') { header("Location: login.php"); exit; }

$tipe = $_POST['tipe'];

// 1. PROSES UPDATE IDENTITAS SEKOLAH
if($tipe == 'identitas'){
    $nama = mysqli_real_escape_string($conn, $_POST['nama_sekolah']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat_sekolah']);
    
    // UPDATE BARU: KEPSEK & EMAIL
    $kepsek = mysqli_real_escape_string($conn, $_POST['nama_kepsek']);
    $email = mysqli_real_escape_string($conn, $_POST['email_sekolah']);
    
    $kop = mysqli_real_escape_string($conn, $_POST['isi_kop']);

    // Cek apakah ada upload logo baru?
    if(!empty($_FILES['logo']['name'])){
        $nama_file = $_FILES['logo']['name'];
        $tmp_file = $_FILES['logo']['tmp_name'];
        $nama_baru = 'logo_'.time().'.jpg'; // Rename biar unik
        
        move_uploaded_file($tmp_file, 'uploads/' . $nama_baru);
        
        // Update dengan logo
        $query = "UPDATE pengaturan SET 
                  nama_sekolah='$nama', 
                  alamat_sekolah='$alamat', 
                  nama_kepsek='$kepsek',
                  email_sekolah='$email',
                  isi_kop_surat='$kop', 
                  logo_sekolah='$nama_baru' 
                  WHERE id=1";
    } else {
        // Update tanpa logo (Logo lama tetap)
        $query = "UPDATE pengaturan SET 
                  nama_sekolah='$nama', 
                  alamat_sekolah='$alamat', 
                  nama_kepsek='$kepsek',
                  email_sekolah='$email',
                  isi_kop_surat='$kop' 
                  WHERE id=1";
    }

    if(mysqli_query($conn, $query)){
        echo "<script>alert('Identitas Sekolah Berhasil Diupdate!'); window.location='dashboard_admin.php?page=pengaturan';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}

// 2. PROSES GANTI PASSWORD ADMIN
elseif($tipe == 'password'){
    $pass = password_hash($_POST['pass_baru'], PASSWORD_DEFAULT);
    $query = "UPDATE users SET password='$pass' WHERE role='admin'";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Password Admin Berhasil Diganti!'); window.location='dashboard_admin.php?page=pengaturan';</script>";
    }
}
?>