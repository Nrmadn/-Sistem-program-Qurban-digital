<?php
session_start();

include "koneksi.php";

// Memeriksa apakah pengguna sudah login sebagai 'berqurban'.dan Jika tidak ada sesi 'id_peserta' atau level bukan 'berqurban', arahkan kembali ke halaman login.
if (!isset($_SESSION['id_peserta']) || $_SESSION['level'] !== 'berqurban') { 
    header("Location: formlogin.html"); 
    exit(); // Hentikan eksekusi skrip setelah pengalihan.
}

// Mengambil ID peserta dari sesi 
$id_peserta = $koneksi->real_escape_string($_SESSION['id_peserta']);

// Query utama untuk mengambil data dari tabel 'data' dan 'peserta'.
$query_peserta_data = "SELECT d.qr_token, d.is_used, d.name, p.jumlah_daging_kg 
                       FROM data d
                       JOIN peserta p ON d.id_peserta = p.id_peserta
                       WHERE d.id_peserta = '$id_peserta'";
$result_peserta_data = $koneksi->query($query_peserta_data);

// Inisialisasi variabel untuk QR token
$qr_token = "";
$is_used = 0;
$pengqurban_name = $_SESSION['username'] ?? 'pengqurban'; 
$jumlah_daging_kg = 0; 

if ($result_peserta_data && $result_peserta_data->num_rows > 0) {
    $row_peserta_data = $result_peserta_data->fetch_assoc();
    $qr_token = $row_peserta_data['qr_token'] ?? "Belum ada QR Code untuk ID Peserta ini.";
    $is_used = $row_peserta_data['is_used'] ?? 0;
    $pengqurban_name = $row_peserta_data['name'] ?? $_SESSION['username'];
    $jumlah_daging_kg = $row_peserta_data['jumlah_daging_kg'] ?? 0; // Mengambil nilai jumlah daging
} else {
    $qr_token = "Data peserta tidak ditemukan.";
    // Jumlah daging tetap 0 jika data tidak ditemukan.
}

// Query untuk menghitung total iuran yang telah dibayarkan oleh pengqurban(jenis 'pemasukan' di tabel 'keuangan').
$query_total_iuran_dibayar = "SELECT SUM(jumlah) as total_dibayar 
                                  FROM keuangan 
                                  WHERE id_peserta = '$id_peserta' 
                                  AND jenis = 'pemasukan'"; 
$result_total_iuran = $koneksi->query($query_total_iuran_dibayar);
$total_iuran_dibayar = 0;
// Memeriksa hasil query dan mengambil total iuran yang dibayar.
if ($result_total_iuran && $result_total_iuran->num_rows > 0) {
    $row_total_iuran = $result_total_iuran->fetch_assoc();
    $total_iuran_dibayar = $row_total_iuran['total_dibayar'] ?? 0;
}

$target_iuran = 0;
$jenis_hewan_qurban_terdeteksi = ''; 
$status_iuran_text = "Tidak Diketahui";
$sisa_iuran = 0;

$HARGA_SAPI_PER_BAGIAN = 3000000; 
$HARGA_KAMBING = 2700000; 

// Asumsi: Jika iuran mencapai harga sapi per bagian, diasumsikan peserta ikut sapi. Jika tidak, dan mencapai harga kambing, diasumsikan ikut kambing.
if ($total_iuran_dibayar >= $HARGA_SAPI_PER_BAGIAN) {
    $jenis_hewan_qurban_terdeteksi = 'Sapi';
    $target_iuran = $HARGA_SAPI_PER_BAGIAN;
} elseif ($total_iuran_dibayar >= $HARGA_KAMBING) {
    $jenis_hewan_qurban_terdeteksi = 'Kambing';
    $target_iuran = $HARGA_KAMBING;
} 

// Menentukan status iuran (Lunas/Belum Lunas)
if ($target_iuran > 0) { 
    if ($total_iuran_dibayar >= $target_iuran) {
        $status_iuran_text = "Lunas (" . htmlspecialchars($jenis_hewan_qurban_terdeteksi) . ")";
        $sisa_iuran = 0;
    } else {
        $sisa_iuran = $target_iuran - $total_iuran_dibayar;
        $status_iuran_text = "Belum Lunas (" . htmlspecialchars($jenis_hewan_qurban_terdeteksi) . ") - Sisa: Rp " . number_format($sisa_iuran, 0, ',', '.');
    }
} else {
    $status_iuran_text = "Belum ada pembayaran iuran tercatat.";
}

// Inisialisasi status pembelian hewan.
$status_hewan_text = "Menunggu Pelunasan Iuran Anda"; 

if ($sisa_iuran <= 0 && $jenis_hewan_qurban_terdeteksi != '') { 
    // Memeriksa apakah sapi sudah dibeli secara umum (total harga sapi 21.000.000).
    $query_pengeluaran_sapi_umum = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM keuangan WHERE keterangan LIKE '%pembelian hewan qurban sapi%' AND jenis = 'pengeluaran' AND jumlah >= 21000000");
    $has_sapi_purchased_general = ($query_pengeluaran_sapi_umum && mysqli_fetch_assoc($query_pengeluaran_sapi_umum)['count'] > 0);

    // Memeriksa apakah kambing sudah dibeli secara umum (harga kambing 2.700.000).
    $query_pengeluaran_kambing_umum = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM keuangan WHERE keterangan LIKE '%pembelian hewan qurban kambing%' AND jenis = 'pengeluaran' AND jumlah >= 2700000"); 
    $has_kambing_purchased_general = ($query_pengeluaran_kambing_umum && mysqli_fetch_assoc($query_pengeluaran_kambing_umum)['count'] > 0);

    // Menentukan status hewan berdasarkan jenis hewan peserta dan status pembelian umum.
    if ($jenis_hewan_qurban_terdeteksi == 'Sapi') {
        if ($has_sapi_purchased_general) {
            $status_hewan_text = "Hewan Qurban (Sapi) Sudah Dibeli";
        } else {
            $status_hewan_text = "Hewan Qurban (Sapi) Dalam Proses Pembelian";
        }
    } elseif ($jenis_hewan_qurban_terdeteksi == 'Kambing') {
        if ($has_kambing_purchased_general) {
            $status_hewan_text = "Hewan Qurban (Kambing) Sudah Dibeli";
        } else {
            $status_hewan_text = "Hewan Qurban (Kambing) Dalam Proses Pembelian";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Pengqurban - QurbanApp</title>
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
            --status-pending: #ffc107; 
            --status-success: #28a745; 
            --status-info: #17a2b8;    
            --status-danger: #dc3545;  
            --status-warning: #ffc107; 
            --status-default: #78909c; 

            --navbar-estimated-height: 70px; 

            
            --meat-info-bg: #e0f7fa; 
            --meat-info-text: #00838f; 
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
            align-items: center;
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

        .status-box {
            padding: 15px 20px;
            border-radius: 0.75rem;
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-align: center; 
        }

        .status-box i {
            font-size: 1.5rem;
        }

        .status-iuran-belum-lunas { background-color: var(--status-danger); color: white; }
        .status-iuran-lunas { background-color: var(--status-success); color: white; }
        .status-iuran-tidak-diketahui { background-color: var(--status-default); color: white; }

        .status-hewan-menunggu-pelunasan { background-color: var(--status-warning); color: #333; }
        .status-hewan-dalam-proses-pembelian { background-color: var(--status-pending); color: #333; }
        .status-hewan-sudah-dibeli { background-color: var(--status-success); color: white; }
        .status-hewan-belum-ada-info { background-color: var(--status-default); color: white; }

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
            background-color: var(--meat-info-bg);
            color: var(--meat-info-text);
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
            border-left: 8px solid var(--meat-info-text); 
        }

        .meat-info-box i {
            font-size: 2rem;
            color: var(--meat-info-text);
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
    <h2>Selamat Datang, <?php echo htmlspecialchars($pengqurban_name); ?></h2>

    <div class="status-box 
        <?php 
        if (str_contains($status_iuran_text, 'Belum Lunas')) echo 'status-iuran-belum-lunas';
        else if (str_contains($status_iuran_text, 'Lunas')) echo 'status-iuran-lunas';
        else echo 'status-iuran-tidak-diketahui'; 
        ?>">
        <i class="fas 
            <?php 
            if (str_contains($status_iuran_text, 'Belum Lunas')) echo 'fa-exclamation-circle'; 
            else if (str_contains($status_iuran_text, 'Lunas')) echo 'fa-check-circle'; 
            else echo 'fa-question-circle'; 
            ?>"></i>
        Status Iuran: <?php echo htmlspecialchars($status_iuran_text); ?>
    </div>

    <div class="status-box 
        <?php 
        if (str_contains($status_hewan_text, 'Menunggu Pelunasan Iuran')) echo 'status-hewan-menunggu-pelunasan';
        else if (str_contains($status_hewan_text, 'Dalam Proses Pembelian')) echo 'status-hewan-dalam-proses-pembelian';
        else if (str_contains($status_hewan_text, 'Sudah Dibeli')) echo 'status-hewan-sudah-dibeli';
        else echo 'status-hewan-belum-ada-info'; 
        ?>">
        <i class="fas 
            <?php 
            if (str_contains($status_hewan_text, 'Menunggu Pelunasan Iuran')) echo 'fa-hourglass-start'; 
            else if (str_contains($status_hewan_text, 'Dalam Proses Pembelian')) echo 'fa-sync-alt'; 
            else if (str_contains($status_hewan_text, 'Sudah Dibeli')) echo 'fa-box'; 
            else echo 'fa-question-circle'; 
            ?>"></i>
        Status Hewan: <?php echo htmlspecialchars($status_hewan_text); ?>
    </div>
    <div class="meat-info-box">
        <i class="fas fa-box-open"></i> 
        <span>Anda akan menerima <strong><?= number_format($jumlah_daging_kg, 0, ',', '.'); ?> kg</strong> daging qurban.</span>
    </div>

    <?php 
    if (str_starts_with($qr_token, 'qr_')): 
    ?>
        <img src="https://api.qrserver.com/v1/create-qr-code/?data=<?php echo urlencode($qr_token); ?>&size=220x220" alt="QR Code Anda">
        <p><strong>QR Token:</strong> <?php echo htmlspecialchars($qr_token); ?></p>

        <?php 
        // Memeriksa apakah QR sudah digunakan (is_used == 0 berarti belum digunakan/diambil)
        if ($is_used == 0): 
        ?>
            <!-- Tombol untuk mengunduh QR Code, aktif jika belum digunakan -->
            <a href="download_qr.php?file=<?php echo urlencode($qr_token) . '.png'; ?>" class="btn">
                <i class="fas fa-download"></i> Unduh QR
            </a>
        <?php else: ?>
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
