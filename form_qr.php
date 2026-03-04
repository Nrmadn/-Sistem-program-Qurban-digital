<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
include "koneksi.php";

$peserta = mysqli_query($koneksi, "SELECT * FROM peserta ORDER BY id_peserta ASC");
$warga = mysqli_query($koneksi, "SELECT nama FROM warga ORDER BY nama ASC");

$peserta2 = mysqli_query($koneksi, "
    SELECT peserta.nik, peserta.level, warga.nama
    FROM peserta
    JOIN warga ON peserta.nik = warga.nik
");
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Generate QR Token</title>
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

        .container-form { 
            background-color: rgba(255, 255, 255, 0.85);
            border-radius: 1.5rem; 
            padding: 2.5rem;
            box-shadow: 0 15px 40px var(--card-shadow);
            max-width: 600px;
            width: 100%;
            margin: 50px auto; 
        }

        h3 {
            color: var(--primary-green); 
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2.2rem; 
            text-align: center; 
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-select {
            border-radius: 0.75rem; 
            padding: 0.75rem 1rem;
            border: 1.8px solid #ccc; 
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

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
            justify-content: center; 
            gap: 8px; 
        }

        .btn-primary {
            background-color: var(--primary-green);
            border-color: var(--primary-green);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--light-green);
            border-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .btn-secondary { 
            background-color: var(--text-muted);
            border-color: var(--text-muted);
            color: white;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background-color: #546e7a;
            border-color: #546e7a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(120, 144, 156, 0.2);
        }

        h3 .fa-mobile-screen-button {
            font-size: 1.8rem;
            vertical-align: middle;
            margin-right: 10px;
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
            .container-form {
                margin: 20px auto;
                padding: 1.5rem;
                border-radius: 1rem;
            }
            h3 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
            .form-select, .btn {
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

<body>

<?php include '_navbar.php'; ?>

    <div class="container-form">
        <h3 class="mb-4"><i class="fa-solid fa-mobile-screen-button"></i> Form Generate QR Token</h3>

        <form action="simpan_qr.php" method="POST">
            <div class="mb-3">
                <label for="id_peserta" class="form-label">ID Peserta</label>
                <select name="id_peserta" id="id_peserta" class="form-select" required>
                    <option value="">-- Pilih ID Peserta --</option>
                    <?php
                    mysqli_data_seek($peserta, 0); 
                    while ($row = mysqli_fetch_assoc($peserta)) {
                        $nik = $row['nik'];
                        $getNama = mysqli_query($koneksi, "SELECT nama FROM warga WHERE nik='$nik'");
                        $dataNama = mysqli_fetch_assoc($getNama);
                        $nama = $dataNama['nama'];

                        echo "<option value='{$row['id_peserta']}' data-nama='{$nama}'>" .
                            "{$row['id_peserta']} - {$row['nik']} - {$row['level']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Warga</label>
                <select name="name" id="name" class="form-select" required>
                    <option value="">-- Pilih Nama --</option>
                    <?php
                    mysqli_data_seek($warga, 0);

                    $result = mysqli_query($koneksi, "
                        SELECT DISTINCT warga.nama
                        FROM peserta
                        JOIN warga ON peserta.nik = warga.nik
                        ORDER BY warga.nama ASC
                    ");
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='{$row['nama']}'>{$row['nama']}</option>";
                    }
                    ?>
                </select>
            </div>


            <div class="mb-3">
                <label for="qr_token" class="form-label">Token Info (Nama - NIK - Level)</label>
                <select name="qr_token" id="qr_token" class="form-select" required>
                    <option value="">-- Pilih Token Info --</option>
                    <?php
                    mysqli_data_seek($peserta2, 0);
                    while ($row = mysqli_fetch_assoc($peserta2)):
                        $token = "qr_" . uniqid();
                        $info = $row['nama'] . " - " . $row['nik'] . " - " . $row['level'];
                        ?>
                        <option value="<?= $token ?>"><?= $info ?></option>
                    <?php endwhile; ?>
                </select>
            </div>


            <input type="hidden" name="is_used" value="0">

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Simpan QR Token</button>
            </div>
        </form>

        <div class="mt-3">
            <a href="kelola_qr.php" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const idPesertaSelect = document.getElementById('id_peserta');
            const namaWargaSelect = document.getElementById('name');

            idPesertaSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const selectedNama = selectedOption.dataset.nama;
                for (let i = 0; i < namaWargaSelect.options.length; i++) {
                    if (namaWargaSelect.options[i].value === selectedNama) {
                        namaWargaSelect.selectedIndex = i;
                        break;
                    }
                }
            });

        });
    </script>
</body>

</html>