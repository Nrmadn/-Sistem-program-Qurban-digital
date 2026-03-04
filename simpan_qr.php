<?php
include "koneksi.php";

$id_peserta = $_POST['id_peserta'];
$name = $_POST['name'];
$qr_token = $_POST['qr_token'];
$is_used = $_POST['is_used'];

$query = "INSERT INTO data (id_peserta, name, qr_token, is_used) 
          VALUES ('$id_peserta', '$name', '$qr_token', '$is_used')";

if (mysqli_query($koneksi, $query)) {
    echo "<script>alert('Data QR berhasil disimpan!'); window.location='form_qr.php';</script>";
} else {
    echo "Gagal menyimpan data: " . mysqli_error($koneksi);
}
?>
