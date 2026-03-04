<?php
include 'koneksi.php';

if (isset($_GET['nik'])) {
    $nik = $_GET['nik'];
    mysqli_query($koneksi, "DELETE FROM warga WHERE nik = '$nik'");
}

header("Location: tampil_warga.php");
exit;
