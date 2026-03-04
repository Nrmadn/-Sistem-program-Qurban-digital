<?php
session_start(); 
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
include "koneksi.php";
$query = "SELECT nik, nama FROM warga ORDER BY nama ASC";
$result = $koneksi->query($query);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Register Pengguna</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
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

        body {
            background: linear-gradient(to bottom, #e9f7ef, #d4efdf); 
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column; 
            align-items: center;
            justify-content: flex-start; 
            padding-top: 70px; 
        }

        .card {
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border: none;
            width: 100%;
            max-width: 600px;
            margin-top: 30px; 
            margin-bottom: 30px; 
        }

        .form-label {
            font-weight: 500;
        }

        .btn-primary {
            background-color: #28a745;
            border: none;
            display: flex;
            align-items: center;
            gap: 5px; 
        }

        .btn-primary:hover {
            background-color: #218838;
        }

        .btn-outline-secondary { 
            color: #6c757d;
            border-color: #6c757d;
            display: flex;
            align-items: center;
            gap: 5px; 
        }
        .btn-outline-secondary:hover {
            background-color: #6c757d;
            color: white;
        }


        .icon-header {
            font-size: 2.2rem;
            color: #28a745;
        }

    
        @media (max-width: 767.98px) {
            body {
                padding-top: 56px; 
            }
            .card {
                padding: 1.5rem;
                margin-top: 20px;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
<?php include '_navbar.php'; ?>

<div class="card">
    <div class="text-center mb-4">
        <i class="fa-solid fa-user-plus icon-header"></i>
        <h4 class="mt-2 fw-bold">Form Registrasi Pengguna</h4>
        <p class="text-muted">Untuk Sistem Informasi Qurban RT 001</p>
    </div>

    <form action="act_register.php" method="post">

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" class="form-control" required placeholder="Masukkan username">
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required placeholder="Masukkan password">
        </div>

        <div class="mb-3">
            <label for="ulang_password" class="form-label">Ulangi Password</label>
            <input type="password" name="ulang_password" class="form-control" required placeholder="Ulangi password">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" required placeholder="Masukkan nama lengkap">
        </div>

        <div class="mb-3">
            <label for="nik" class="form-label">NIK</label>
            <select name="nik" class="form-select" required>
                <option value="">-- Pilih NIK --</option>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($row['nik']) ?>">
                        <?= htmlspecialchars($row['nik']) ?> - <?= htmlspecialchars($row['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-4">
            <label for="level" class="form-label">Pilih Level Pengguna</label>
            <select name="level" class="form-select" required>
                <option value="">-- Pilih Level --</option>
                <option value="admin">🤵‍♂️ Admin</option>
                <option value="panitia">👤 Panitia</option>
                <option value="warga">👥 Warga</option>
                <option value="berqurban">🐄 Berqurban</option>
            </select>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fa-solid fa-paper-plane me-1"></i> Submit
            </button>
            <button type="reset" class="btn btn-outline-secondary">
                <i class="fa-solid fa-rotate-right me-1"></i> Reset
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>

</body>

</html>