<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
require 'phpqrcode/qrlib.php';
$conn = new mysqli('localhost', 'root', '', 'db_qurban');

$message = '';
$qrcode_html = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'];

    $stmt = $conn->prepare("SELECT d.id, d.name, p.level FROM data d JOIN peserta p ON d.id_peserta = p.id_peserta WHERE d.id = ? AND d.is_used = 0");
    $stmt->bind_param('i', $item_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $token = uniqid('qr_', true);
        $url = "http://localhost/Qurban/verify_qr.php?token=" . $token;

        $update = $conn->prepare("UPDATE data SET qr_token = ?, is_used = 0 WHERE id = ?");
        $update->bind_param('si', $token, $item_id);
        $update->execute();

        if (!is_dir('qrcodes')) {
            mkdir('qrcodes', 0777, true); 
        }
        $file = "qrcodes/" . $token . ".png";
        QRcode::png($url, $file);

        $message = "QR Code berhasil digenerate untuk: <strong>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars(ucfirst($row['level'])) . ")</strong>";
        $qrcode_html = "<img src='$file' alt='QR Code' class='img-fluid mt-3 qr-display-img'>";
    } else {
        $message = "Data tidak ditemukan atau sudah digunakan.";
    }
}

$query_dropdown = "SELECT d.id, d.name, p.level 
                   FROM data d 
                   JOIN peserta p ON d.id_peserta = p.id_peserta 
                   WHERE d.is_used = 0 
                   ORDER BY d.name ASC";
$result_not_used_for_dropdown = $conn->query($query_dropdown);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Generate QR Code</title>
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
            --error-bg: #ffebee; 
            --error-text: #d32f2f; 
            --success-bg: #e8f5e9;
            --success-text: var(--primary-green); 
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
            border-radius: 1rem;
            padding: 2.5rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            max-width: 800px; 
            margin-top: 40px;
            margin-bottom: 40px;
            margin-left: auto; 
            margin-right: auto;
        }

        h2 {
            text-align: center;
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 2rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2rem;
        }

        .alert {
            border-radius: 0.75rem;
            font-weight: 600;
            border: 1.5px solid;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border-color: var(--success-text);
        }
        .alert-danger {
            background-color: var(--error-bg);
            color: var(--error-text);
            border-color: var(--error-text);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
        }

        .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1.8px solid #ccc;
            transition: border-color 0.3s ease;
        }
        .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25); 
            outline: none;
        }

        .btn-primary {
            background-color: var(--primary-green);
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px; 
        }
        .btn-primary:hover {
            background-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 80, 0.2);
        }

        .qr-display-img {
            display: block; 
            margin: 0 auto; 
            border: 5px solid white; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
        }

        
        .btn-back-to-dashboard {
            background-color: var(--text-muted); 
            border: none;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            color: white;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none; 
            display: inline-flex; 
            align-items: center;
            gap: 8px; 
            margin-bottom: 2rem;
            float: right; 
        }
        .btn-back-to-dashboard:hover {
            background-color: #546e7a; 
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(120, 144, 156, 0.2);
            color: white; 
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
                margin-top: 20px; 
            }
            h2 {
                font-size: 1.8rem;
            }
            .btn-back-to-dashboard {
                float: none; 
                width: 100%;
                margin-bottom: 1.5rem;
            }
        
            .row.g-3 > .col-auto {
                width: 100%;
                margin-bottom: 1rem; 
            }
            .row.g-3 > .col-auto:last-child {
                margin-bottom: 0;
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

<div class="container my-4">
    <a href="kelola_qr.php" class="btn-back-to-dashboard">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h2 class="mb-4">Generate QR Code</h2>

    <?php if ($message): ?>
        <div class="alert <?= strpos($message, 'berhasil') !== false ? 'alert-success' : 'alert-danger' ?>" role="alert">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="row g-3 align-items-center justify-content-center">
        <div class="col-auto">
            <label for="item_id" class="form-label visually-hidden">Pilih Data</label>
        </div>
        <div class="col-auto">
            <select name="item_id" id="item_id" class="form-select" required>
                <option value="" disabled selected>-- Pilih Data untuk Generate QR --</option>
                <?php
                if ($result_not_used_for_dropdown && $result_not_used_for_dropdown->num_rows > 0) {
                    while ($row = $result_not_used_for_dropdown->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($row['id']) ?>">
                            <?= htmlspecialchars($row['name']) ?> (<?= htmlspecialchars(ucfirst($row['level'])) ?>)
                        </option>
                    <?php endwhile;
                } else { ?>
                    <option value="" disabled>Tidak ada data yang belum memiliki QR</option>
                <?php } ?>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-qrcode"></i> Generate QR
            </button>
        </div>
    </form>

    <?php if ($qrcode_html): ?>
        <div class="mt-4 text-center">
            <h3>QR Code Terakhir Digenerate:</h3>
            <?= $qrcode_html ?>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php
$conn->close();
?>