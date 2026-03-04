<?php
include 'koneksi.php';

session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header('Location: login.php');
    exit();
}

if (isset($_GET['username'])) {
    $username_to_delete = mysqli_real_escape_string($koneksi, $_GET['username']);

    $query = "DELETE FROM register WHERE username = '$username_to_delete'";

    if (mysqli_query($koneksi, $query)) {
        header('Location: tampilregister.php?status=success');
    } else {
        header('Location: tampilregister.php?status=error&message=' . urlencode(mysqli_error($koneksi)));
    }
    mysqli_close($koneksi);
    exit();
} else {
    header('Location: tampilregister.php?status=error&message=Username tidak spesifik untuk dihapus.');
    exit();
}
?>