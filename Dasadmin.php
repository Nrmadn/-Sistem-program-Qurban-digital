<?php
session_start();
// memastikan hanya admin yang bisa mengakses halaman ini.
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

include "koneksi.php";
// Mengambil total jumlah warga dari tabel 'warga'.
$totalWarga = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM warga"))['total'] ?? 0;
// Mengambil total jumlah peserta qurban dari tabel 'peserta'.
$totalPeserta = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peserta"))['total'] ?? 0;
// Mengambil data saldo dari tabel 'saldo' dengan id = 1.
$saldo_data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM saldo WHERE id = 1"));

$totalIuranHewan = $saldo_data['total_iuranhewan'] ?? 0;
$totalPengeluaranHewan = $saldo_data['total_pengeluaranhewan'] ?? 0;
$saldoBersihIuranHewan = $saldo_data['saldobersih_iuranhewan'] ?? 0;

$totalBiayaAdministrasi = $saldo_data['total_biayaadministrasi'] ?? 0;
$totalPengeluaranAdministrasi = $saldo_data['total_pengeluaranadministrasi'] ?? 0;
$saldoBersihAdministrasi = $saldo_data['saldobersih_administrasi'] ?? 0;

$sisaSaldoBersihKeseluruhan = $saldo_data['saldobersih_keseluruhan'] ?? 0;
// Menghitung total pemasukan dan pengeluaran keleluruhan
$totalPemasukanGlobal = $totalIuranHewan + $totalBiayaAdministrasi;
$totalPengeluaranGlobal = $totalPengeluaranHewan + $totalPengeluaranAdministrasi;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Sistem Qurban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --background-start: #e0f2f7;
            --background-end: #c8e6c9;
            --text-dark: #37474f;
            --text-muted: #78909c;
            --card-bg: #ffffff;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --navbar-bg: #212529;
            --info-stat: #29b6f6;
            --danger-stat: #ef5350;
            --warning-stat: #ffca28;
            --primary-stat: #42a5f5;
            --success-stat: #66bb6a;
            --secondary-stat: #9e9e9e; 
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
        }

        .navbar.fixed-top {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1030;
        }

        .navbar {
            background-color: var(--navbar-bg);
            padding: 1rem 2rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: #ffffff !important;
            transition: color 0.3s ease;
        }

        .navbar-brand:hover {
            color: var(--light-green) !important;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #ffffff !important;
        }

        .nav-link.text-danger:hover {
            color: #ffdddd !important;
        }

        .container {
            flex-grow: 1;
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .text-welcome {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 3rem;
            margin-top: 2rem;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
            background-color: var(--card-bg);
            border: none;
            border-left: 8px solid var(--primary-green);
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(46, 125, 50, 0.1);
        }

        .card-body {
            padding: 1.8rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin-bottom: 0.6rem;
            color: var(--text-dark);
        }

        .card-text {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 1.2rem;
        }

        .statistic-card {
            color: #fff;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 150px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: none;
        }

        .statistic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .statistic-card h6 {
            font-weight: 500;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .statistic-card h4, .statistic-card h3 {
            font-weight: 700;
            margin-top: 0.5rem;
            font-size: 1.8rem;
        }
        .statistic-card h3 {
            font-size: 2.2rem;
        }

        .statistic-card i {
            font-size: 2.5rem;
            margin-bottom: 0.8rem;
            opacity: 0.9;
        }

        .bg-info-stat { background-color: var(--info-stat); }
        .bg-danger-stat { background-color: var(--danger-stat); }
        .bg-warning-stat { background-color: var(--warning-stat); }
        .bg-primary-stat { background-color: var(--primary-stat); }
        .bg-success-stat { background-color: var(--success-stat); }
        .bg-secondary-stat { background-color: var(--secondary-stat); }

        .btn-primary {
            background-color: var(--primary-green);
            border: none;
            border-radius: 0.75rem;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-primary:hover {
            background-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.2);
        }

        <?php
        for ($i = 1; $i <= 5; $i++) {
            echo ".card:nth-child($i) { animation-delay: " . ($i * 0.1) . "s; }\n";
        }
        ?>

        @media (max-width: 767.98px) {
            body {
                padding-top: 56px;
            }
            .container {
                margin-top: 1rem;
                margin-bottom: 1rem;
            }
            .text-welcome {
                font-size: 1.8rem;
                margin-bottom: 2rem;
                margin-top: 1rem;
            }
            .statistic-card {
                min-height: 120px;
                padding: 1rem;
            }
            .statistic-card h4, .statistic-card h3 {
                font-size: 1.5rem;
            }
            .statistic-card i {
                font-size: 2rem;
            }
            .card-body {
                padding: 1.2rem;
            }
            .card-title {
                font-size: 1rem;
            }
            .card-text {
                font-size: 0.85rem;
            }
            .btn-primary {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>

    <?php include '_navbar.php'; ?>

    <div class="container">
        <div class="text-center text-welcome">🏬 Selamat datang di Dashboard Admin!</div>

        <div class="row g-4 mb-5 justify-content-center">
            <div class="col-md-6 col-lg-3 d-flex">
                <div class="statistic-card bg-success-stat w-100">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h6>Saldo Iuran Hewan</h6>
                    <p class="mb-0">Pemasukan: Rp <?= number_format($totalIuranHewan, 0, ',', '.'); ?></p>
                    <p class="mb-0">Pengeluaran: Rp <?= number_format($totalPengeluaranHewan, 0, ',', '.'); ?></p>
                    <h4>Rp <?= number_format($saldoBersihIuranHewan, 0, ',', '.'); ?></h4>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 d-flex">
                <div class="statistic-card bg-info-stat w-100">
                    <i class="fas fa-cash-register"></i>
                    <h6>Saldo Administrasi</h6>
                    <p class="mb-0">Pemasukan: Rp <?= number_format($totalBiayaAdministrasi, 0, ',', '.'); ?></p>
                    <p class="mb-0">Pengeluaran: Rp <?= number_format($totalPengeluaranAdministrasi, 0, ',', '.'); ?></p>
                    <h4>Rp <?= number_format($saldoBersihAdministrasi, 0, ',', '.'); ?></h4>
                </div>
            </div>

            <div class="col-md-8 col-lg-4 d-flex">
                <div class="statistic-card bg-warning-stat w-100">
                    <i class="fas fa-wallet"></i>
                    <h5 class="mb-1">Saldo Bersih Total</h5>
                    <h3>Rp <?= number_format($sisaSaldoBersihKeseluruhan, 0, ',', '.'); ?></h3>
                </div>
            </div>

            <div class="col-md-6 col-lg-3 d-flex">
                 <div class="statistic-card bg-info-stat w-100">
                    <i class="fas fa-users"></i>
                    <h6>Total Warga</h6>
                    <h4><?= $totalWarga; ?></h4>
                </div>
            </div>

             <div class="col-md-6 col-lg-3 d-flex">
                <div class="statistic-card bg-success-stat w-100"> <i class="fas fa-user-check"></i>
                    <h6>Peserta Qurban</h6>
                    <h4><?= $totalPeserta; ?></h4>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4 col-lg-4">
                <div class="card bg-light border-info">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-id-card fa-lg mb-2"></i><br> Kelola Data Warga</h5>
                        <p class="card-text">Data lengkap penduduk warga RT.</p>
                        <a href="tampil_warga.php" class="btn btn-primary">Lihat</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-4">
                <div class="card bg-light border-primary">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users fa-lg mb-2"></i><br> Kelola Pengguna</h5>
                        <p class="card-text">Warga, Panitia, dan Peserta Qurban.</p>
                        <a href="tampil_peserta.php" class="btn btn-primary">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-4">
                <div class="card bg-light border-success">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-wallet fa-lg mb-2"></i><br> Keuangan</h5>
                        <p class="card-text">Uang masuk dan keluar.</p>
                        <a href="tampil_keuangan.php" class="btn btn-primary">Lihat</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 justify-content-between mb-5">
            <div class="col-md-4 col-lg-4">
                <div class="card bg-light border-danger">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-drumstick-bite fa-lg mb-2"></i><br> Pembagian Daging
                        </h5>
                        <p class="card-text">Data distribusi daging qurban.</p>
                        <a href="pembagiandaging.php" class="btn btn-primary">Kelola</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 col-lg-4">
                <div class="card bg-light border-warning">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-qrcode fa-lg mb-2"></i><br> QR Code</h5>
                        <p class="card-text">Generate dan cek status QR.</p>
                        <a href="kelola_qr.php" class="btn btn-primary">Atur QR</a>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>

</body>

</html>