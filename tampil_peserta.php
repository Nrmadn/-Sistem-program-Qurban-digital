<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
include 'koneksi.php'; 

$edit_id = $_GET['edit_id'] ?? null; 

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    
    $stmt = $koneksi->prepare("DELETE FROM peserta WHERE id_peserta = ?");
    if ($stmt) {
        $stmt->bind_param("s", $id_to_delete);
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Peserta berhasil dihapus.";
        } else {
            $_SESSION['error_message'] = "Gagal menghapus peserta: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = "Gagal menyiapkan statement hapus: " . $koneksi->error;
    }
    header("Location: tampil_peserta.php"); 
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_peserta_in_place'])) {
    $id_peserta_update = $_POST['id_peserta_update']; 
    $new_level = $_POST['level_update'];

    if (empty($id_peserta_update) || empty($new_level)) { 
        $_SESSION['error_message'] = "Gagal memperbarui data: Level wajib diisi.";
        header("Location: tampil_peserta.php");
        exit;
    }

    $update_peserta_query = "UPDATE peserta SET level = ? WHERE id_peserta = ?";
    $stmt_peserta = $koneksi->prepare($update_peserta_query);

    if ($stmt_peserta) {
        $stmt_peserta->bind_param("ss", $new_level, $id_peserta_update); 

        if ($stmt_peserta->execute()) {
            $_SESSION['success_message'] = "Data peserta berhasil diperbarui!";
        } else {
            $_SESSION['error_message'] = "Gagal memperbarui data peserta: " . $stmt_peserta->error;
        }
        $stmt_peserta->close();
    } else {
        $_SESSION['error_message'] = "Gagal menyiapkan statement update peserta: " . $koneksi->error;
    }
    
    header("Location: tampil_peserta.php"); 
    exit;
}

$query_peserta_list = mysqli_query($koneksi, "
    SELECT peserta.id_peserta, peserta.nik, peserta.level, warga.nama
    FROM peserta 
    LEFT JOIN warga ON peserta.nik = warga.nik
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peserta Qurban</title>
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
            --success-badge-bg: var(--primary-green); 
            --warning-badge-bg: #FFC107;
            --table-header-bg: var(--primary-green); 
            --table-header-text: #ffffff; 
            --table-striped-odd: rgba(255, 255, 255, 0.6); 
            --table-hover-bg: rgba(255, 255, 255, 0.8); 
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            margin: 0;
            padding-top: 70px; 
            box-sizing: border-box;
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
            font-size: 2rem; 
            text-align: center; 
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

        .btn-edit {
            background-color: #007bff; 
            border-color: #007bff;
            color: white;
            padding: 0.5rem 1rem; 
            font-size: 0.9rem;
            border-radius: 0.5rem;
        }
        .btn-edit:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(0, 123, 255, 0.2);
        }

        .btn-delete {
            background-color: #dc3545; 
            border-color: #dc3545;
            color: white;
            padding: 0.5rem 1rem; 
            font-size: 0.9rem;
            border-radius: 0.5rem;
        }
        .btn-delete:hover {
            background-color: #c82333;
            border-color: #c82333;
            transform: translateY(-1px);
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.2);
        }


        .btn-secondary {
            background-color: #6c757d; 
            border-color: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
        }

        .table {
            background-color: #ffffff; 
            border-radius: 1rem; 
            overflow: hidden; 
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05); 
        }

        .table-bordered th, .table-bordered td {
            border-color: #e0e0e0; 
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: var(--table-striped-odd); 
        }

        .table-hover tbody tr:hover {
            background-color: var(--table-hover-bg); 
        }

        .table-success {
            background-color: var(--table-header-bg) !important; 
            color: var(--table-header-text) !important; 
        }
        
        .table-success th {
            border-bottom: 2px solid var(--primary-green);
        }

        .badge {
            padding: 0.5em 0.8em;
            border-radius: 0.5rem;
            font-weight: 600;
        }
        .badge.bg-success {
            background-color: var(--success-badge-bg) !important; 
            color: white !important;
        }
        .badge.bg-warning {
            background-color: var(--warning-badge-bg) !important; 
            color: var(--text-dark) !important; 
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
            .container {
                padding: 1.5rem;
            }
            h3 {
                font-size: 1.8rem;
            }
            .mb-3 {
                display: flex;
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
            .table thead, .table tbody, .table tr, .table td, .table th {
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
            .table tbody td.action-buttons {
                text-align: right !important;
                padding-top: 15px; 
                padding-bottom: 15px; 
                display: flex;
                flex-direction: column; 
                gap: 10px;
                align-items: center; 
            }
            .table tbody td:nth-of-type(1):before { content: "ID"; }
            .table tbody td:nth-of-type(2):before { content: "NIK"; }
            .table tbody td:nth-of-type(3):before { content: "Nama"; }
            .table tbody td:nth-of-type(4):before { content: "Level"; }
            .table tbody td:nth-of-type(5):before { content: "Aksi"; }

            .table td .form-control-in-table, 
            .table td .form-select-in-table {
                width: 100%;
                min-width: 80px;
                padding: 0.375rem 0.75rem; 
                font-size: 0.875rem; 
                line-height: 1.5;
                border-radius: 0.25rem;
                border: 1px solid #ced4da;
                transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                box-sizing: border-box; 
            }
            .table td .form-control-in-table:focus,
            .table td .form-select-in-table:focus {
                border-color: #86b7fe;
                outline: 0;
                box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            }
            .table td .form-control-in-table[readonly] {
                background-color: #e9ecef;
                opacity: 1;
                cursor: not-allowed;
            }

            .table td .action-buttons-in-place {
                display: flex;
                flex-direction: column; 
                gap: 5px;
                align-items: center; 
            }
            .table td .action-buttons-in-place .btn {
                padding: 0.25rem 0.5rem; 
                font-size: 0.8rem;
                border-radius: 0.3rem;
                width: 100%; 
                max-width: 80px; 
            }
            .table td .action-buttons-in-place .btn-primary {
                background-color: #198754;
                border-color: #198754;
            }
            .table td .action-buttons-in-place .btn-primary:hover {
                background-color: #157347;
                border-color: #146c43;
            }
            .table td .action-buttons-in-place .btn-secondary {
                background-color: #6c757d; 
                border-color: #6c757d;
            }
            .table td .action-buttons-in-place .btn-secondary:hover {
                background-color: #5c636a;
                border-color: #565e64;
            }
        }
    </style>
</head>
<body class="bg-light">
<?php include '_navbar.php'; // Asumsi _navbar.php ada di direktori yang sama dengan tampil_peserta.php ?>

<div class="container my-5">
    <h3 class="mb-4 text-center">🐐 Data Peserta Qurban RT 001</h3>

    <?php
    if (isset($_SESSION['success_message'])) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">' . $_SESSION['success_message'] . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        unset($_SESSION['success_message']);
    }
    if (isset($_SESSION['error_message'])) {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">' . $_SESSION['error_message'] . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
        unset($_SESSION['error_message']);
    }
    ?>

    <div class="mb-3 d-flex justify-content-start flex-wrap gap-2">
        <a href="formpeserta.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Tambah Peserta
        </a>
        <a href="dasadmin.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-success text-center">
                <tr>
                    <th>ID</th>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Aksi</th> </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($query_peserta_list) > 0) : ?>
                    <?php while ($row = mysqli_fetch_assoc($query_peserta_list)) : ?>
                        <?php if ($edit_id === $row['id_peserta']) : ?>
                            <form action="tampil_peserta.php" method="POST">
                                <input type="hidden" name="update_peserta_in_place" value="1">
                                <input type="hidden" name="id_peserta_update" value="<?= htmlspecialchars($row['id_peserta']) ?>">
                                <tr>
                                    <td class="text-center" data-label="ID">
                                        <?= htmlspecialchars($row['id_peserta']) ?>
                                    </td>
                                    <td data-label="NIK">
                                        <input type="text" value="<?= htmlspecialchars($row['nik']) ?>" class="form-control-in-table" readonly>
                                    </td>
                                    <td data-label="Nama">
                                        <input type="text" value="<?= htmlspecialchars($row['nama'] ?? '') ?>" class="form-control-in-table" readonly>
                                    </td>
                                    <td class="text-center" data-label="Level">
                                        <select name="level_update" class="form-select-in-table" required>
                                            <option value="berqurban" <?= ($row['level'] === 'berqurban') ? 'selected' : '' ?>>Berqurban</option>
                                            <option value="penerima" <?= ($row['level'] === 'penerima') ? 'selected' : '' ?>>Penerima Daging</option>
                                        </select>
                                    </td>
                                    <td class="text-center action-buttons-in-place" data-label="Aksi">
                                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-save"></i> Simpan</button>
                                        <a href="tampil_peserta.php" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i> Batal</a>
                                    </td>
                                </tr>
                            </form>
                        <?php else :  ?>
                            <tr>
                                <td class="text-center" data-label="ID"><?= htmlspecialchars($row['id_peserta']) ?></td>
                                <td data-label="NIK"><?= htmlspecialchars($row['nik']) ?></td>
                                <td data-label="Nama"><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
                                <td class="text-center" data-label="Level"><?= htmlspecialchars(ucfirst($row['level'])) ?></td>
                                <td class="text-center action-buttons" data-label="Aksi">
                                    <a href="tampil_peserta.php?edit_id=<?= htmlspecialchars($row['id_peserta']) ?>" class="btn btn-edit btn-sm me-2">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="tampil_peserta.php?action=delete&id=<?= htmlspecialchars($row['id_peserta']) ?>" class="btn btn-delete btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus peserta ini?');">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data peserta Qurban.</td> </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>
</html>
<?php
$koneksi->close();
?>