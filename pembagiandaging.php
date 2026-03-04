<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

include "koneksi.php";

$update = mysqli_query($koneksi, "
    UPDATE peserta p
    JOIN data d ON p.id_peserta = d.id_peserta
    SET p.status_ambil = 'sudah'
    WHERE d.is_used = 1
");

$query = mysqli_query($koneksi, "
    SELECT p.nik, p.level, p.jumlah_daging_kg, p.status_ambil, w.nama
    FROM peserta p
    JOIN warga w ON p.nik = w.nik
    ORDER BY p.id_peserta ASC, w.nama ASC, p.level ASC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pembagian Daging</title>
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
            max-width: 900px; 
            margin-top: 40px; 
            margin-bottom: 40px;
        }

        h3 {
            color: var(--primary-green); 
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2.2rem;
            text-align: center; 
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

        .status-badge {
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .status-badge.status-sudah {
            background-color: var(--primary-green);
            color: white;
        }
        .status-badge.status-belum {
            background-color: #dc3545; 
            color: white;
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
            .table th, .table td {
                padding: 0.6rem 0.8rem; 
                font-size: 0.85rem;
            }
            .table thead th:nth-child(1), 
            .table tbody td:nth-child(1) {
            }
            .table thead th:nth-child(3),
            .table tbody td:nth-child(3) {
            }
        }
    </style>
</head>
<body class="bg-light"> <?php include '_navbar.php'; ?>

<div class="container">
    <h3 class="mb-4">📦 Form Pembagian Daging Qurban</h3>

    <div class="mb-3 d-flex justify-content-end">
        <a href="dasadmin.php" class="btn btn-secondary"> <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-success text-center">
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Jumlah Daging (kg)</th>
                    <th>Status Ambil</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($query) > 0) : ?>
                <?php while ($row = mysqli_fetch_assoc($query)) : 
                    $daging = 0;
                    if ($row['level'] === 'berqurban') {
                        $daging = 4;
                    } elseif ($row['level'] === 'warga' || $row['level'] === 'panitia') {
                        $daging = 2;
                    }
                ?>
                    <tr>
                        <td class="text-center"><?= htmlspecialchars($row['nik']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars(ucfirst($row['level'])); ?></td>
                        <td class="text-center"><?= htmlspecialchars($daging); ?></td>
                        <td class="text-center">
                            <span class="status-badge <?= $row['status_ambil'] === 'sudah' ? 'status-sudah' : 'status-belum'; ?>">
                                <?= $row['status_ambil'] === 'sudah' ? '<i class="fas fa-check-circle"></i> Sudah' : '<i class="fas fa-times-circle"></i> Belum'; ?>
                            </span>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr>
                    <td colspan="5" class="text-center">Belum ada data peserta pembagian daging.</td>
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