<?php
session_start(); 
include "koneksi.php";

if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

$id_peserta_raw = $_POST['id_peserta']; 
$jenis = $_POST['jenis_transaksi']; 

$id_perlengkapan = null; 
if (isset($_POST['id_perlengkapan']) && $_POST['id_perlengkapan'] !== '') {
    $id_perlengkapan = $_POST['id_perlengkapan'];
}

$keterangan = $_POST['keterangan'];
$jumlah = $_POST['jumlah'];
$tanggal = $_POST['tanggal'];

$id_peserta_for_db = null; 

if ($jenis === 'pengeluaran') {
    $id_peserta_for_db = NULL; 
} else { 
    if (!empty($id_peserta_raw) && is_numeric($id_peserta_raw) && (int)$id_peserta_raw > 0) {
        $id_peserta_for_db = (int)$id_peserta_raw;
    } else {
        echo "<script>alert('ID Peserta tidak valid untuk jenis transaksi Pemasukan. Harap pilih peserta.'); history.back();</script>";
        exit;
    }
}

$bound_id_perlengkapan = ($id_perlengkapan === null) ? NULL : (int)$id_perlengkapan;
$bound_jumlah = (int)$jumlah;

$sql = "INSERT INTO keuangan (id_peserta, jenis, id_perlengkapan, keterangan, jumlah, tanggal)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "isisis", $id_peserta_for_db, $jenis, $bound_id_perlengkapan, $keterangan, $bound_jumlah, $tanggal);

    if (mysqli_stmt_execute($stmt)) {
        echo "<script>alert('Data keuangan berhasil disimpan'); window.location.href='keuangan.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data: " . mysqli_stmt_error($stmt) . "'); history.back();</script>";
    }

    mysqli_stmt_close($stmt);

} else {
    echo "<script>alert('Gagal menyiapkan statement: " . mysqli_error($koneksi) . "'); history.back();</script>";
}

mysqli_close($koneksi);
?>