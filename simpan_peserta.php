<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nik = $_POST['nik'];
    $level = $_POST['level'];
    $jumlah_daging = $_POST['jumlah_daging_kg'] ?? 0;
    $status = $_POST['status_ambil'] ?? 'belum';

    $sql = "INSERT INTO peserta (nik, level, jumlah_daging_kg, status_ambil)
            VALUES ('$nik', '$level', '$jumlah_daging', '$status')";

    if (mysqli_query($koneksi, $sql)) {
        echo "<script>alert('Data peserta berhasil disimpan!'); window.location.href='tampil_peserta.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.'); window.history.back();</script>";
    }
}
?>
