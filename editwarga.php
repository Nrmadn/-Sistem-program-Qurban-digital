<?php
include 'koneksi.php';

$nik = $_POST['nik'];
$nama = $_POST['nama'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$alamat = $_POST['alamat'];
$agama = $_POST['agama'];
$status = $_POST['status_perkawinan'];
$pekerjaan = $_POST['pekerjaan'];
$kewarganegaraan = $_POST['kewarganegaraan'];

$query = "UPDATE warga SET 
    nama='$nama',
    tempat_lahir='$tempat_lahir',
    tanggal_lahir='$tanggal_lahir',
    jenis_kelamin='$jenis_kelamin',
    alamat='$alamat',
    agama='$agama',
    status_perkawinan='$status',
    pekerjaan='$pekerjaan',
    kewarganegaraan='$kewarganegaraan'
    WHERE nik='$nik'";

if (mysqli_query($koneksi, $query)) {
    header("Location: tampil_warga.php"); 
    exit();
} else {
    echo "Gagal memperbarui data: " . mysqli_error($koneksi);
}
?>
