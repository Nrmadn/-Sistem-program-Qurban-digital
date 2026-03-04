<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

include 'koneksi.php';

$admin_name = 'N/A'; 
$admin_nik = 'N/A';  

$query_admin = mysqli_query($koneksi, "SELECT namalengkap, nik FROM register WHERE username = '{$_SESSION['username']}' AND level = 'admin' LIMIT 1");
if ($query_admin && mysqli_num_rows($query_admin) > 0) {
    $admin_data = mysqli_fetch_assoc($query_admin);
    $admin_name = $admin_data['namalengkap'];
    $admin_nik = $admin_data['nik'];
}

$query = mysqli_query($koneksi, "
    SELECT 
        k.*, 
        w.nama AS nama_warga, 
        w.nik, 
        perl.nama_perlengkapan 
    FROM keuangan k
    LEFT JOIN peserta p ON k.id_peserta = p.id_peserta
    LEFT JOIN warga w ON p.nik = w.nik
    LEFT JOIN perlengkapan perl ON k.id_perlengkapan = perl.id_perlengkapan
    ORDER BY k.tanggal DESC, k.id_keuangan DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Keuangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-green: #4CAF50;
            --light-green: #81C784;
            --background-start: #e8f5e9;
            --background-end: #dce7dc;
            --text-dark: #37474f;
            --text-muted: #78909c;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --navbar-bg: #212529;
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            margin: 0;
            box-sizing: border-box;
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
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 15px 40px var(--card-shadow);
            margin-top: 40px;
            margin-bottom: 40px;
        }

        h3 {
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2.2rem;
        }

        .btn {
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-success {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            color: white;
        }

        .btn-success:hover {
            background-color: var(--light-green);
            border-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .btn-secondary {
            background-color: var(--text-muted);
            border-color: var(--text-muted);
            color: white;
        }

        .btn-secondary:hover {
            background-color: #546e7a;
            border-color: #546e7a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(120, 144, 156, 0.2);
        }

        .table {
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .table thead.table-success {
            background-color: var(--primary-green);
            color: white;
        }

        .table thead th {
            border-bottom: 2px solid var(--light-green);
            padding: 1rem 1.25rem;
            font-weight: 600;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: rgba(76, 175, 80, 0.05);
        }

        .table tbody td {
            padding: 0.8rem 1.25rem;
            vertical-align: middle;
            border-color: #e0e0e0;
        }

        .badge {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 0.5rem;
        }
        .badge.bg-success {
            background-color: var(--primary-green) !important;
            color: white !important;
        }
        .badge.bg-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }

        @media (max-width: 767.98px) {
            .container {
                padding: 1.5rem;
                border-radius: 1rem;
            }
            h3 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
            .mb-3 {
                flex-direction: column;
            }
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .ms-2 {
                margin-left: 0 !important;
            }
            .table th, .table td {
                padding: 0.6rem 0.8rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body class="bg-light">
<?php include '_navbar.php'; ?>

<div class="container my-5">
    <h3 class="mb-4 text-center">💰 Rekap Data Keuangan Qurban</h3>

    <div class="mb-3 d-flex flex-column flex-md-row justify-content-center">
        <a href="keuangan.php" class="btn btn-success mb-2 mb-md-0 me-md-2">
            <i class="fas fa-plus"></i> Tambah Data Keuangan
        </a>
        <a href="dasadmin.php" class="btn btn-secondary"> <i class="fas fa-arrow-left"></i> kembali
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-success text-center">
                <tr>
                    <th>ID Peserta</th>
                    <th>Peserta</th>
                    <th>NIK</th>
                    <th>Jenis</th>
                    <th>Perlengkapan (Jika Ada)</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($query)) : ?>
                        <tr>
                            <td class="text-center"><?= htmlspecialchars($row['id_peserta'] ?? '-') ?></td>
                            <td>
                                <?php 
                                // Cek jika ini transaksi pengeluaran dan id_peserta NULL
                                if ($row['jenis'] === 'pengeluaran' && $row['id_peserta'] === null) {
                                    echo htmlspecialchars($admin_name); 
                                } else {
                                    echo htmlspecialchars($row['nama_warga'] ?? '-'); 
                                }
                                ?>
                            </td>
                            <td>
                                <?php 
                                // Cek jika ini transaksi pengeluaran dan id_peserta NULL
                                if ($row['jenis'] === 'pengeluaran' && $row['id_peserta'] === null) {
                                    echo htmlspecialchars($admin_nik); 
                                } else {
                                    echo htmlspecialchars($row['nik'] ?? '-'); 
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <span class="badge <?= $row['jenis'] === 'pemasukan' ? 'bg-success' : 'bg-danger' ?>">
                                    <?= htmlspecialchars(ucfirst($row['jenis'])) ?>
                                </span>
                            </td>
                            <td><?= htmlspecialchars($row['nama_perlengkapan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['keterangan'] ?? '-') ?></td>
                            <td>Rp <?= number_format($row['jumlah'] ?? 0, 0, ',', '.') ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['tanggal'] ?? '-') ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data keuangan.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>
</html>