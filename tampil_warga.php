<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

include 'koneksi.php'; 
$query = mysqli_query($koneksi, "SELECT * FROM warga");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Warga - Sistem Qurban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --background-start: #e0f2f7;
            --background-end: #c8e6c9;
            --text-dark: #37474f;
            --text-muted: #78909c;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --table-header-bg: #42a5f5;
            --table-header-text: #ffffff;
            --table-striped-odd: rgba(255, 255, 255, 0.6);
            --table-hover-bg: rgba(255, 255, 255, 0.8);
            --navbar-bg: #212529; 
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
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
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            margin-top: 3rem; 
            margin-bottom: 3rem;
        }

        h3 {
            color: var(--primary-green);
            font-weight: 700;
            font-size: 2rem;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .btn-success {
            background-color: var(--primary-green);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-success:hover {
            background-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.2);
        }

        .btn-secondary {
            background-color: var(--text-muted);
            /* Darker grey for secondary */
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-secondary:hover {
            background-color: #546e7a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(120, 144, 156, 0.2);
        }

        .btn-danger, .btn-warning { 
            border-radius: 0.5rem;
            padding: 0.4rem 0.8rem;
            font-weight: 500;
            transition: transform 0.2s ease;
        }

        .btn-danger:hover, .btn-warning:hover {
            transform: translateY(-1px);
        }

        .table {
            border-radius: 0.8rem;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background-color: var(--table-header-bg);
            color: var(--table-header-text);
        }

        .table thead th {
            padding: 1rem 0.75rem;
            vertical-align: middle;
        }

        .table tbody tr {
            background-color: #ffffff;
        }

        .table tbody tr:nth-of-type(odd) {
            background-color: var(--table-striped-odd);
        }

        .table tbody tr:hover {
            background-color: var(--table-hover-bg);
            transform: translateY(-1px);
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .table td {
            vertical-align: middle;
            padding: 0.75rem;
        }

        .text-green {
            color: var(--primary-green);
        }
    </style>
</head>

<body class="bg-light">
    <?php include '_navbar.php'; ?>

    <div class="container my-5">
        <h3 class="mb-4 text-center" style="color: var(--primary-green);">📋 Data Warga RT 001</h3>

        <div class="d-flex justify-content-between mb-3">
            <a href="form_warga.php" class="btn btn-success"><i class="fas fa-plus-circle me-1"></i> Tambah Data</a>
            <a href="Dasadmin.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-primary text-center">
                    <tr>
                        <th>NIK</th>
                        <th>Nama</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Jenis Kelamin</th>
                        <th>Alamat</th>
                        <th>Agama</th>
                        <th>Status</th>
                        <th>Pekerjaan</th>
                        <th>Kewarganegaraan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nik']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['tempat_lahir']) ?></td>
                            <td><?= htmlspecialchars($row['tanggal_lahir']) ?></td>
                            <td><?= $row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                            <td><?= htmlspecialchars($row['alamat']) ?></td>
                            <td><?= htmlspecialchars($row['agama']) ?></td>
                            <td><?= htmlspecialchars($row['status_perkawinan']) ?></td>
                            <td><?= htmlspecialchars($row['pekerjaan']) ?></td>
                            <td><?= htmlspecialchars($row['kewarganegaraan']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editModal<?= $row['nik']; ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="hapus_warga.php?nik=<?= $row['nik']; ?>" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <div class="modal fade" id="editModal<?= $row['nik']; ?>" tabindex="-1"
                            aria-labelledby="editModalLabel<?= $row['nik']; ?>" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <form action="editwarga.php" method="post">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editModalLabel<?= $row['nik']; ?>">Edit Data Warga</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="nik" value="<?= $row['nik']; ?>">
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label>Nama</label>
                                                    <input type="text" name="nama" class="form-control"
                                                        value="<?= htmlspecialchars($row['nama']); ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label>Tempat Lahir</label>
                                                    <input type="text" name="tempat_lahir" class="form-control"
                                                        value="<?= htmlspecialchars($row['tempat_lahir']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label>Tanggal Lahir</label>
                                                    <input type="date" name="tanggal_lahir" class="form-control"
                                                        value="<?= $row['tanggal_lahir']; ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label>Jenis Kelamin</label>
                                                    <select name="jenis_kelamin" class="form-control">
                                                        <option value="L" <?= $row['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                                        <option value="P" <?= $row['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label>Alamat</label>
                                                <input type="text" name="alamat" class="form-control"
                                                    value="<?= htmlspecialchars($row['alamat']); ?>" required>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label>Agama</label>
                                                    <input type="text" name="agama" class="form-control"
                                                        value="<?= htmlspecialchars($row['agama']); ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label>Status Perkawinan</label>
                                                    <input type="text" name="status_perkawinan" class="form-control"
                                                        value="<?= htmlspecialchars($row['status_perkawinan']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col">
                                                    <label>Pekerjaan</label>
                                                    <input type="text" name="pekerjaan" class="form-control"
                                                        value="<?= htmlspecialchars($row['pekerjaan']); ?>" required>
                                                </div>
                                                <div class="col">
                                                    <label>Kewarganegaraan</label>
                                                    <input type="text" name="kewarganegaraan" class="form-control"
                                                        value="<?= htmlspecialchars($row['kewarganegaraan']); ?>" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-success">Simpan</button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>