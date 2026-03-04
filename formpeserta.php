<?php
session_start(); 
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
include "koneksi.php";

$warga = mysqli_query($koneksi, "SELECT nik, nama FROM warga ORDER BY nama ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Tambah Peserta</title>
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
            max-width: 600px; 
            width: 100%; 
            margin-top: 40px; 
            margin-bottom: 40px;
            margin-left: auto; 
            margin-right: auto; 
        }

        h3 {
            color: var(--primary-green); 
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2rem; 
            text-align: center; 
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border-radius: 0.75rem; 
            padding: 0.75rem 1rem;
            border: 1.8px solid #ccc;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25); 
            outline: none;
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
            width: 100%; 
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
            margin-top: 1rem;
        }

        .btn-secondary:hover {
            background-color: #546e7a;
            border-color: #546e7a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(120, 144, 156, 0.2);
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
                border-radius: 1rem;
                margin-top: 20px; 
            }
            h3 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
            .form-control,
            .form-select,
            .btn {
                padding: 0.65rem 1rem; 
                font-size: 0.95rem;
            }
            .navbar-nav {
                padding-top: 10px;
            }
            .navbar-nav .nav-item {
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body class="bg-light py-5">
<?php include '_navbar.php'; ?>

<div class="container">
    <h3 class="mb-4 text-center">🐏 Form Tambah Peserta Qurban</h3>

    <form action="simpan_peserta.php" method="POST">
        <div class="mb-3">
            <label for="nik" class="form-label">Pilih NIK Warga</label>
            <select name="nik" id="nik" class="form-select" required>
                <option value="">-- Pilih NIK & Nama --</option>
                <?php while ($row = mysqli_fetch_assoc($warga)) : ?>
                    <option value="<?= htmlspecialchars($row['nik']) ?>"><?= htmlspecialchars($row['nik']) ?> - <?= htmlspecialchars($row['nama']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Sebagai</label>
            <select name="level" id="level" class="form-select" required>
                <option value="">-- Pilih Peran --</option>
                <option value="warga">Warga</option>
                <option value="panitia">Panitia</option>
                <option value="berqurban">Berqurban</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah_daging_kg" class="form-label">Jumlah Daging (kg)</label>
            <input type="number" step="0.1" name="jumlah_daging_kg" class="form-control" value="0">
        </div>

        <div class="mb-3">
            <label for="status_ambil" class="form-label">Status Pengambilan</label>
            <select name="status_ambil" class="form-select">
                <option value="belum">Belum</option>
                <option value="sudah">Sudah</option>
            </select>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="tampil_peserta.php" class="btn btn-secondary mt-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </form>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>
</html>