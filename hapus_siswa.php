<?php
session_start();
include 'koneksi.php';

// Cek Admin
if(($_SESSION['role'] ?? '') != 'admin') { header("Location: login.php"); exit; }

if(isset($_GET['id'])){
    $id_pendaftaran = $_GET['id'];

    // 1. AMBIL DATA DULU (Kita butuh user_id dan nama file)
    $query = mysqli_query($conn, "SELECT user_id, file_kk, file_akta, file_foto FROM pendaftaran WHERE id='$id_pendaftaran'");
    $data = mysqli_fetch_assoc($query);
    
    // Cek apakah data ditemukan
    if($data) {
        $user_id = $data['user_id']; // Simpan ID Akun User

        // 2. HAPUS FILE FISIK DI FOLDER (Agar hemat penyimpanan)
        if(!empty($data['file_kk']) && file_exists("uploads/".$data['file_kk'])) unlink("uploads/".$data['file_kk']);
        if(!empty($data['file_akta']) && file_exists("uploads/".$data['file_akta'])) unlink("uploads/".$data['file_akta']);
        if(!empty($data['file_foto']) && file_exists("uploads/".$data['file_foto'])) unlink("uploads/".$data['file_foto']);
        
        // Cek juga jika ada bukti pembayaran di tabel pembayaran
        $q_bayar = mysqli_query($conn, "SELECT bukti_pembayaran FROM pembayaran WHERE pendaftaran_id='$id_pendaftaran'");
        while($bayar = mysqli_fetch_assoc($q_bayar)){
            if(!empty($bayar['bukti_pembayaran']) && file_exists("uploads/".$bayar['bukti_pembayaran'])) {
                unlink("uploads/".$bayar['bukti_pembayaran']);
            }
        }

        // 3. HAPUS DATA PENDAFTARAN (Otomatis hapus pembayaran jika Foreign Key diset Cascade, tapi kita hapus manual biar aman)
        mysqli_query($conn, "DELETE FROM pembayaran WHERE pendaftaran_id='$id_pendaftaran'");
        mysqli_query($conn, "DELETE FROM pendaftaran WHERE id='$id_pendaftaran'");

        // 4. HAPUS AKUN LOGIN (USER) - INI TAMBAHANNYA
        // Menghapus baris di tabel users agar mereka tidak bisa login lagi
        $hapus_user = mysqli_query($conn, "DELETE FROM users WHERE id='$user_id'");

        if($hapus_user){
            header("Location: dashboard_admin.php?pesan=sukses_hapus_total");
        } else {
            echo "Gagal menghapus user: " . mysqli_error($conn);
        }
    } else {
        echo "Data tidak ditemukan.";
    }
}
?>