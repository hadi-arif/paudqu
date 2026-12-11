<?php
include 'koneksi.php';

if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $tempat = mysqli_real_escape_string($conn, $_POST['tempat']);
    $tgl = $_POST['tgl'];
    $jk = $_POST['jk'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $ayah = mysqli_real_escape_string($conn, $_POST['ayah']);
    $ibu = mysqli_real_escape_string($conn, $_POST['ibu']);

    $sql = "UPDATE pendaftaran SET 
            nama_lengkap_anak='$nama', 
            tempat_lahir='$tempat', 
            tanggal_lahir='$tgl', 
            jenis_kelamin='$jk', 
            alamat_rumah='$alamat',
            nama_ayah='$ayah',
            nama_ibu='$ibu'
            WHERE id='$id'";

    if(mysqli_query($conn, $sql)){
        header("Location: dashboard_admin.php?pesan=sukses_edit");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>