<?php
include "koneksi.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik                = $_POST['nik'];
    $nama               = $_POST['nama'];
    $tempat_lahir       = $_POST['tempat_lahir'];
    $tanggal_lahir      = $_POST['tanggal_lahir'];
    $jenis_kelamin      = $_POST['jenis_kelamin'];
    $alamat             = $_POST['alamat'];
    $agama              = $_POST['agama'];
    $status_perkawinan  = $_POST['status_perkawinan'];
    $pekerjaan          = $_POST['pekerjaan'];
    $kewarganegaraan    = $_POST['kewarganegaraan'];

    if (strlen($nik) != 16 || !is_numeric($nik)) {
        echo "<script>alert('NIK harus 16 digit angka.'); history.back();</script>";
        exit;
    }

    $cek = mysqli_query($koneksi, "SELECT * FROM warga WHERE nik = '$nik'");
    if (mysqli_num_rows($cek) > 0) {
        echo "<script>alert('NIK sudah terdaftar!'); history.back();</script>";
        exit;
    }

    $sql = "INSERT INTO warga (
                nik, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, 
                alamat, agama, status_perkawinan, pekerjaan, kewarganegaraan
            ) VALUES (
                '$nik', '$nama', '$tempat_lahir', '$tanggal_lahir', '$jenis_kelamin', 
                '$alamat', '$agama', '$status_perkawinan', '$pekerjaan', '$kewarganegaraan'
            )";

    $query = mysqli_query($koneksi, $sql);

    if ($query) {
        echo "<script>alert('Data warga berhasil disimpan!'); window.location.href='tampil_warga.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data.'); history.back();</script>";
    }
} else {
    echo "<script>alert('Akses tidak valid.'); window.location.href='form_data_warga.php';</script>";
}
?>
