<?php
session_start();
include "../../function.php";

if (!isset($_SESSION['user']) || !isAdmin()) {
    echo "<script>alert('Akses ditolak!'); window.location='../../index.php';</script>";
    exit;
}

$id = $_GET['id'];
$koneksi->query("DELETE FROM tb_buku WHERE id='$id'");

echo "<script>window.location.href='?page=buku';</script>";
?>
