<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['id_peserta']) || $_SESSION['level'] !== 'warga') {
    header("Location: formlogin.html"); 
    exit(); // Hentikan eksekusi skrip setelah pengalihan.
}

// Mengambil ID peserta dari sesi 
$id_peserta = $koneksi->real_escape_string($_SESSION['id_peserta']);

// Query untuk mengambil nama lengkap warga dari tabel 'data'.
$query_nama_lengkap = "SELECT name FROM data WHERE id_peserta = '$id_peserta'";
$result_nama_lengkap = $koneksi->query($query_nama_lengkap);

$display_name = $_SESSION['username'] ?? 'Warga'; 
if ($result_nama_lengkap && $result_nama_lengkap->num_rows > 0) {
    $row_nama_lengkap = $result_nama_lengkap->fetch_assoc();
    $display_name = $row_nama_lengkap['name'] ?? $display_name; 
}

$query = "SELECT d.qr_token, d.is_used, p.jumlah_daging_kg 
          FROM data d
          JOIN peserta p ON d.id_peserta = p.id_peserta
          WHERE d.id_peserta = '$id_peserta'"; 
$result = $koneksi->query($query);

$qr_token = "";
$is_used = 0;
$jumlah_daging_kg = 0; // Inisialisasi variabel untuk jumlah daging

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $qr_token = $row['qr_token'] ?? ""; 
    $is_used = $row['is_used'] ?? 0;     
    $jumlah_daging_kg = $row['jumlah_daging_kg'] ?? 0; 
} else {
    $qr_token = "Belum ada QR Code untuk ID Peserta ini.";
    // jumlah_daging_kg tetap 0 jika data peserta tidak ditemukan.
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Warga - QurbanApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-green: #4CAF50; 
            --light-green: #81C784;    
            --background-start: #e8f5e9; 
            --background-end: #dce7dc;  
            --text-dark: #37474f;    
            --text-muted: #78909c;    
            --card-shadow: rgba(0, 0, 0, 0.08); 
            --navbar-estimated-height: 70px; 
            --info-status-bg: #e0f7fa; 
            --info-status-text: #00838f;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden; 
        }

        body {
            font-family: 'Poppins', sans-serif; 
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column; 
            justify-content: center; 
            color: var(--text-dark); 
            padding-top: var(--navbar-estimated-height); 
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 56px; 
            }
        }

        .container {
            background-color: #ffffff;
            padding: 3.5rem 4rem;
            width: 100%;
            max-width: 700px;
            border-radius: 1.5rem;
            box-shadow: 0 15px 40px var(--card-shadow); 
            text-align: center;
        }

        h2 {
            color: var(--primary-green); 
            font-size: 2.2rem; 
            margin-bottom: 1.5rem;
            font-weight: 700; 
        }

        img {
            margin: 25px auto; 
            max-width: 220px; 
            height: auto;
            border: 6px solid var(--primary-green); 
            border-radius: 0.8rem; 
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3); 
            display: block; 
        }

        p {
            color: var(--text-dark); 
            font-size: 1.1rem; 
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .btn {
            padding: 14px 35px;
            font-size: 1rem; 
            background: var(--primary-green); 
            color: white;
            border: none;
            border-radius: 0.75rem; 
            font-weight: 600; 
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex; 
            align-items: center;
            gap: 8px; 
            margin-top: 10px;
        }

        .btn:hover {
            background: var(--light-green); 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2); 
        }

        .btn:disabled {
            background: var(--text-muted); 
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .meat-info-box {
            background-color: var(--info-status-bg);
            color: var(--info-status-text);
            padding: 18px 25px;
            border-radius: 1rem;
            margin-top: 30px;
            margin-bottom: 30px;
            font-size: 1.25rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border-left: 8px solid var(--info-status-text); 
        }

        .meat-info-box i {
            font-size: 2rem;
            color: var(--info-status-text);
        }

        @media screen and (max-width: 600px) {
            .container {
                padding: 2rem;
                max-width: 90%;
            }
            .btn {
                width: 100%;
                font-size: 1rem;
                padding: 12px 25px; 
            }
            h2 {
                font-size: 1.8rem;
            }
            .meat-info-box {
                font-size: 1rem;
                padding: 15px 20px;
            }
            .meat-info-box i {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<?php 
include '_navbar.php'; 
?>

<div class="container">
    <h2>Selamat Datang, <?php echo htmlspecialchars($display_name); ?></h2>

    <div class="meat-info-box">
        <i class="fas fa-box-open"></i> 
        <span>Anda akan menerima <strong><?= number_format($jumlah_daging_kg, 0, ',', '.'); ?> kg</strong> daging qurban.</span>
    </div>

    <?php 
    if (str_starts_with($qr_token, 'qr_')): 
    ?>
        <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo urlencode($qr_token); ?>&size=220x220" alt="QR Code Anda">
        <!-- Menampilkan QR Token dalam bentuk teks -->
        <p><strong>QR Token:</strong> <?php echo htmlspecialchars($qr_token); ?></p>

        <?php 
        // Memeriksa apakah QR sudah digunakan atau belom
        if ($is_used == 0): 
        ?>
            <!-- Tombol untuk mengunduh QR Code, aktif jika belum digunakan -->
            <a href="download_qr.php?file=<?php echo urlencode($qr_token) . '.png'; ?>" class="btn">
                <i class="fas fa-download"></i> Unduh QR
            </a>
        <?php else: ?>
            <!-- Tombol dinonaktifkan jika QR sudah digunakan -->
            <button class="btn" disabled>
                <i class="fas fa-check-circle"></i> QR Sudah Diambil
            </button>
        <?php endif; ?>

    <?php else: ?>
        <!-- Menampilkan pesan jika tidak ada QR Code atau data tidak ditemukan -->
        <p><?php echo htmlspecialchars($qr_token); ?></p>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
