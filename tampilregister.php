<?php
include 'koneksi.php';

session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header('Location: login.php');
    exit();
}
$query_users = mysqli_query($koneksi, "
    SELECT
        r.username,
        r.password,
        r.nik,
        w.nama AS nama_warga,
        r.namalengkap,
        r.level,
        r.id_peserta
    FROM
        register r
    LEFT JOIN
        warga w ON r.nik = w.nik
    ORDER BY r.username ASC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna Aplikasi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom, #e9f7ef, #d4efdf);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            color: #37474f;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin-top: 110px;
            margin-bottom: 40px;
            flex-grow: 1;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1030;
            background-color: #343a40;
            color: white;
        }

        h3 {
            color: #2e7d32;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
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
            background-color: #4CAF50;
            border-color: #4CAF50;
        }

        .btn-success:hover {
            background-color: #388e3c;
            border-color: #388e3c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
        }

        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            padding: 0.5rem 1rem;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(13, 110, 253, 0.2);
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
            padding: 0.5rem 1rem;
        }

        .btn-danger:hover {
            background-color: #c82333;
            border-color: #bd2130;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.2);
        }

        .table {
            background-color: #ffffff;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .table thead.table-success {
            background-color: #4CAF50 !important;
            color: #ffffff !important;
        }

        .table thead.table-success th {
            border-bottom: 2px solid #388e3c;
        }

        .table-bordered th,
        .table-bordered td {
            border-color: #e0e0e0;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.6);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .badge {
            padding: 0.5em 0.8em;
            border-radius: 0.5rem;
            font-weight: 600;
        }

        td {
            vertical-align: middle;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-buttons .btn {
            white-space: nowrap;
        }
        @media (max-width: 767.98px) {
            body {
                padding-top: 56px;
            }

            .container {
                padding: 1.5rem;
                margin-top: 76px;
                margin-bottom: 20px;
            }

            .navbar {
                position: fixed;
                top: 0;
                width: 100%;
                z-index: 1030;
            }

            h3 {
                font-size: 1.8rem;
            }

            .mb-3 {
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .table thead,
            .table tbody,
            .table tr,
            .table td,
            .table th {
                display: block;
            }

            .table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .table tr {
                border: 1px solid #e0e0e0;
                margin-bottom: 10px;
                border-radius: 0.75rem;
            }

            .table td {
                border: none;
                border-bottom: 1px solid #e0e0e0;
                position: relative;
                padding-left: 50%;
                text-align: right !important;
            }

            .table td:last-child {
                border-bottom: none;
            }

            .table td:before {
                content: attr(data-label);
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: bold;
                text-align: left;
            }

            .table .text-center {
                text-align: right !important;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .action-buttons .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <?php include '_navbar.php'; ?>

    <div class="container">
        <h3><i class="fas fa-users-cog me-2"></i>Manajemen Pengguna Aplikasi</h3>

        <div class="mt-3">
            <?php
            if (isset($_GET['status'])) {
                if ($_GET['status'] == 'success') {
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">Data berhasil diupdate/dihapus.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                } elseif ($_GET['status'] == 'error') {
                    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">Terjadi kesalahan: ' . htmlspecialchars($_GET['message'] ?? 'Unknown error') . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
                }
            }
            ?>
        </div>

        <div class="mb-3 d-flex justify-content-start flex-wrap gap-2">
            <a href="formregister.php" class="btn btn-success">
                <i class="fas fa-user-plus"></i> Tambah Pengguna Baru
            </a>
            <a href="dasadmin.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-success text-center">
                    <tr>
                        <th>Username</th>
                        <th>Nama Lengkap User</th>
                        <th>NIK (Warga)</th>
                        <th>Nama Warga</th>
                        <th>Level</th>
                        <th>ID Peserta</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query_users) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query_users)): ?>
                            <tr data-username="<?= htmlspecialchars($row['username']) ?>">
                                <td data-label="Username"><?= htmlspecialchars($row['username']) ?></td>
                                <td data-label="Nama Lengkap User"><?= htmlspecialchars($row['namalengkap']) ?></td>
                                <td data-label="NIK (Warga)"><?= htmlspecialchars($row['nik']) ?></td>
                                <td data-label="Nama Warga"><?= htmlspecialchars($row['nama_warga'] ?? '-') ?></td>
                                <td data-label="Level" class="text-center">
                                    <span class="badge bg-<?php
                                    if ($row['level'] == 'admin')
                                        echo 'danger';
                                    else if ($row['level'] == 'panitia')
                                        echo 'primary';
                                    else if ($row['level'] == 'berqurban')
                                        echo 'info';
                                    else
                                        echo 'secondary';
                                    ?>">
                                        <?= htmlspecialchars(ucfirst($row['level'])) ?>
                                    </span>
                                </td>
                                <td data-label="ID Peserta" class="text-center">
                                    <?= htmlspecialchars($row['id_peserta'] ?? '-') ?>
                                </td>
                                <td data-label="Aksi" class="text-center action-buttons">
                                    <a href="edit_register.php?username=<?= htmlspecialchars($row['username']) ?>"
                                        class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="delete_register.php?username=<?= htmlspecialchars($row['username']) ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data pengguna terdaftar.</td>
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