<?php
session_start();
include 'koneksi.php';

if(($_SESSION['role'] ?? '') != 'admin') { header("Location: login.php"); exit; }

if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM pesan WHERE id='$id'");
    header("Location: dashboard_admin.php?page=pesan");
}
?>