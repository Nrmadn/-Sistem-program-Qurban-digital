<?php
session_start();
if (!isset($_SESSION['username']) || ($_SESSION['level'] !== 'warga' && $_SESSION['level'] !== 'berqurban')) {
    header("Location: formlogin.html");
    exit;
}

include "koneksi.php";

$informasi = []; 
$stmt = $koneksi->prepare("SELECT * FROM informasi ORDER BY id DESC LIMIT 1");
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $informasi = $result->fetch_assoc();
}
$stmt->close();

$koneksi->close();

$tanggal_formatted = "Belum ada tanggal";
if (!empty($informasi['tanggal_pelaksanaan'])) {
    $tanggal_formatted = date('d F Y', strtotime($informasi['tanggal_pelaksanaan']));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Qurban - Sistem Qurban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --background-start: #e8f5e9;
            --background-end: #dce7dc;
            --text-dark: #37474f;
            --text-muted: #78909c;
            --card-bg: #ffffff;
            --card-shadow: rgba(0, 0, 0, 0.08);
            --navbar-bg: #212529;
            --navbar-height: 70px;
        }

        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            padding-top: var(--navbar-height); 
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 56px; 
            }
        }

        .undangan-container {
            flex-grow: 1;
            max-width: 700px;
            margin: 2rem auto; 
            background-color: var(--card-bg);
            border-radius: 1.5rem;
            box-shadow: 0 15px 40px var(--card-shadow);
            padding: 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            border: 5px solid var(--primary-green); 
        }

        .undangan-container::before {
            content: '';
            position: absolute;
            top: -20px;
            left: -20px;
            right: -20px;
            bottom: -20px;
            background: linear-gradient(45deg, #e8f5e9, #dce7dc, #e8f5e9); 
            z-index: -1;
            border-radius: 2rem;
            filter: blur(15px); 
        }

        .undangan-header {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 1rem;
            position: relative;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.1);
        }

        .undangan-header::after {
            content: '';
            display: block;
            width: 80px;
            height: 3px;
            background-color: var(--light-green);
            margin: 1rem auto 2rem auto;
            border-radius: 5px;
        }

        .undangan-subtext {
            font-size: 1.1rem;
            color: var(--text-dark);
            margin-bottom: 2rem;
            line-height: 1.6;
        }

        .undangan-detail {
            background-color: #f8f9fa;
            border: 1px dashed #e0e0e0;
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .detail-item {
            margin-bottom: 1rem;
            font-size: 1rem;
            color: var(--text-dark);
        }

        .detail-item strong {
            color: var(--primary-green);
            font-weight: 600;
        }

        .detail-icon {
            color: var(--light-green);
            margin-right: 0.75rem;
        }

        .undangan-pesan {
            font-style: italic;
            color: var(--text-muted);
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e0e0e0;
            font-size: 0.95rem;
        }

        .no-info-card {
            background-color: var(--card-bg);
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            padding: 2rem;
            text-align: center;
            margin: 2rem auto;
            max-width: 600px;
        }

        .no-info-card i {
            font-size: 3rem;
            color: var(--light-green);
            margin-bottom: 1rem;
        }

        .btn-back-dashboard {
            background-color: #6c757d;
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 2rem;
            color: white;
            text-decoration: none; 
        }

        .btn-back-dashboard:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
            color: white;
        }
    </style>
</head>

<body>
    <?php include '_navbar.php'; ?>

    <div class="undangan-container">
        <?php if (!empty($informasi)): ?>
            <div class="undangan-header">
                PEMBERITAHUAN PELAKSANAAN QURBAN
            </div>
            <p class="undangan-subtext">
                Dengan hormat, kami memberitahukan kepada seluruh warga dan pengqrban terkait informasi penting pelaksanaan dan pengambilan daging kurban.
            </p>

            <div class="undangan-detail">
                <div class="detail-item">
                    <i class="fas fa-calendar-alt detail-icon"></i> <strong>Tanggal Pelaksanaan:</strong> <?php echo htmlspecialchars($tanggal_formatted); ?>
                </div>
                <div class="detail-item">
                    <i class="fas fa-map-marker-alt detail-icon"></i> <strong>Lokasi Pelaksanaan:</strong> <?php echo htmlspecialchars($informasi['lokasi_pelaksanaan'] ?? 'Informasi belum tersedia'); ?>
                </div>
                <div class="detail-item">
                    <i class="fas fa-clock detail-icon"></i> <strong>Estimasi Pengambilan Daging:</strong> <?php echo htmlspecialchars($informasi['estimasi_pengambilan_daging'] ?? 'Informasi belum tersedia'); ?>
                </div>
                <div class="detail-item">
                    <i class="fas fa-home detail-icon"></i> <strong>Lokasi Pengambilan Daging:</strong> <?php echo htmlspecialchars($informasi['Lokasi_Pengambilan'] ?? 'Informasi belum tersedia'); ?>
                </div>
            </div>

            <?php if (!empty($informasi['pesan_tambahan'])): ?>
                <p class="undangan-pesan">
                    <i class="fas fa-bell detail-icon"></i> **Pesan Tambahan:** <?php echo htmlspecialchars($informasi['pesan_tambahan']); ?>
                </p>
            <?php endif; ?>

        <?php else: ?>
            <div class="no-info-card">
                <i class="fas fa-exclamation-circle"></i>
                <h3 class="section-title" style="font-size: 1.5rem; margin-bottom: 1rem;">Belum Ada Informasi Tersedia</h3>
                <p class="text-muted">Panitia belum mengumumkan informasi terkait pelaksanaan dan pengambilan daging kurban. Mohon bersabar.</p>
            </div>
        <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>

</html>