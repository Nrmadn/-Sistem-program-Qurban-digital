<?php
session_start(); 
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Warga Qurban</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #e9f7ef, #d4efdf);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 70px;
        }
        .form-card {
            background-color: #fff;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: auto;
            width: 100%; 
            margin-top: 40px; 
            margin-bottom: 40px;
        }
        h3 {
            color: #2e7d32;
            font-weight: bold;
            text-align: center;
            margin-bottom: 2rem;
        }
        .btn-success {
            background-color: #4caf50;
            border: none;
        }
        .btn-success:hover {
            background-color: #388e3c;
        }
        footer {
            text-align: center;
            padding: 1rem;
            font-size: 0.9rem;
            background-color: white;
            color: #555;
            margin-top: auto;
        }
        .navbar {
            background-color: #212529 !important; 
            padding: 1rem 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%; 
            top: 0; 
            left: 0;
            z-index: 1030; 
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #ffffff !important;
            transition: color 0.3s ease;
        }
        .navbar-brand:hover {
            color: #f0f0f0 !important;
        }
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            transition: color 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }
        .navbar-nav .nav-link:hover {
            color: white !important;
            background-color: rgba(255, 255, 255, 0.1);
        }
        .navbar-nav .nav-item .text-white {
            padding: 0.5rem 1rem;
            color: white !important;
        }
        .navbar-nav .nav-link.text-danger:hover {
            background-color: rgba(220, 53, 69, 0.2) !important;
        }
        .navbar-toggler {
            border-color: rgba(255, 255, 255, 0.5) !important;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 56px; 
            }
            .form-card {
                padding: 1.5rem;
                border-radius: 1rem;
                margin-top: 20px; 
            }
            h3 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
        }
    </style>
</head>
<body>
<?php include '_navbar.php'; ?>

<div class="container py-5">
    <div class="form-card">
        <h3><i class="fa-solid fa-user-pen me-2"></i>Input Data Diri</h3>
        <form action="simpan_warga.php" method="POST" class="mt-4">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Agama</label>
                    <select name="agama" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Islam">Islam</option>
                        <option value="Kristen">Kristen</option>
                        <option value="Hindu">Hindu</option>
                        <option value="Buddha">Buddha</option>
                        <option value="Katolik">Katolik</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Status Perkawinan</label>
                    <select name="status_perkawinan" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Kawin">Kawin</option>
                        <option value="Belum Kawin">Belum Kawin</option>
                        <option value="Cerai Hidup">Cerai Hidup</option>
                        <option value="Cerai Mati">Cerai Mati</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pekerjaan</label>
                    <input type="text" name="pekerjaan" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label">Kewarganegaraan</label>
                    <select name="kewarganegaraan" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="WNI">WNI</option>
                        <option value="WNA">WNA</option>
                    </select>
                </div>

                <div class="col-12 d-grid mt-3">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Kirim Data
                    </button>
                    <a href="tampil_warga.php" class="btn btn-secondary mt-3">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<footer>
    © 2024 Qurban RT 001 Desa AAAA
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>
</html>