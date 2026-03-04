<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_peserta = $_POST['id_peserta'] ?? '';
    $qr_token = $_POST['qr_token'] ?? ''; 

    if (!ctype_digit($id_peserta)) {
        $error = "ID Peserta harus berupa angka.";
    } elseif (empty($qr_token)) {
        $error = "QR Token harus diisi.";
    } else {
        $check_stmt = $koneksi->prepare("SELECT COUNT(*) FROM peserta WHERE id_peserta = ?");
        $check_stmt->bind_param('i', $id_peserta);
        $check_stmt->execute();
        $check_stmt->bind_result($count);
        $check_stmt->fetch();
        $check_stmt->close();

        if ($count > 0) {
            $stmt = $koneksi->prepare("UPDATE peserta SET qr_filename = ? WHERE id_peserta = ?");
            $stmt->bind_param('si', $qr_token, $id_peserta);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
                $success = "QR Code berhasil diinput untuk ID Peserta $id_peserta.";
            } else {
                $error = "QR Code sama atau gagal update karena masalah lain.";
            }
            $stmt->close();
        } else {
            $error = "ID Peserta $id_peserta tidak ditemukan. Pastikan ID Peserta benar dan sudah terdaftar.";
        }
    }
}
$result = $koneksi->query("
    SELECT 
        p.nik, 
        p.level, 
        d.name, 
        d.is_used 
    FROM data d
    JOIN peserta p ON d.id_peserta = p.id_peserta
    ORDER BY d.name ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Kelola QR Code Warga - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
            --table-header-bg: var(--primary-green);
            --table-header-text: #ffffff;
            --table-striped-odd: rgba(255, 255, 255, 0.6); 
            --table-hover-bg: rgba(255, 255, 255, 0.8); 
            --error-bg: #ffebee; 
            --error-text: #d32f2f; 
            --success-bg: #e8f5e9; 
            --success-text: var(--primary-green); 
            --status-downloaded-color: var(--primary-green); 
            --status-not-downloaded-color: #e67e22;
            --navbar-bg: #212529; 
        }

        body {
            background: radial-gradient(circle at top left, var(--background-start) 0%, var(--background-end) 100%);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
            color: var(--text-dark);
            margin: 0;
            padding: 0;
            box-sizing: border-box;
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

        h1:first-of-type {
            margin-top: 40px;
        }

        h1, h2 {
            text-align: center;
            color: var(--primary-green);
            font-weight: 700;
            margin-bottom: 30px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.05);
            font-size: 2.2rem;
        }
        h2 {
            font-size: 1.8rem;
        }

        form {
            background: rgba(255, 255, 255, 0.85);
            max-width: 480px;
            margin: 0 auto 40px auto;
            padding: 25px 30px;
            border-radius: 1rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-dark);
        }

        input[type="text"] {
            width: 100%;
            padding: 12px 10px;
            margin-bottom: 20px;
            border: 1.8px solid #ccc;
            border-radius: 0.75rem;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }

        input[type="text"]:focus {
            border-color: var(--primary-green);
            outline: none;
        }

        button[type="submit"] {
            background-color: var(--primary-green);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 0.75rem;
            font-size: 17px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            font-weight: 600;
        }

        button[type="submit"]:hover {
            background-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.2);
        }

        .message {
            max-width: 480px;
            margin: 0 auto 20px auto;
            padding: 15px 20px;
            border-radius: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            box-sizing: border-box;
        }

        .error {
            background-color: var(--error-bg);
            color: var(--error-text);
            border: 1.5px solid var(--error-text);
        }

        .success {
            background-color: var(--success-bg);
            color: var(--success-text);
            border: 1.5px solid var(--success-text);
        }

        hr {
            max-width: 480px;
            margin: 40px auto;
            border: none;
            border-top: 1px solid #ddd;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 10px 30px var(--card-shadow);
            border-radius: 1rem;
            overflow: hidden;
            margin-bottom: 40px;
        }

        th, td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: var(--table-header-bg);
            color: var(--table-header-text);
            font-weight: 700;
        }

        tbody tr:nth-of-type(odd) {
            background-color: var(--table-striped-odd);
        }

        tr:hover {
            background-color: var(--table-hover-bg);
        }

        .button-group {
            text-align: center;
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
            padding: 0 10px;
            box-sizing: border-box;
        }

        .button-group a {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            font-weight: 600;
            border-radius: 0.75rem;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
            gap: 8px;
        }
        .button-group a:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
        }

        .button-group .btn-generate,
        .button-group .btn-manual-input { 
            background-color: var(--primary-green);
            color: white;
        }

        .button-group .btn-generate:hover,
        .button-group .btn-manual-input:hover { 
            background-color: var(--light-green);
        }

        .status-downloaded {
            color: var(--status-downloaded-color);
            font-weight: 600;
        }
        .status-not-downloaded {
            color: var(--status-not-downloaded-color);
            font-weight: 600;
        }

        @media screen and (max-width: 768px) {
            body {
                padding: 15px;
            }
            h1 {
                font-size: 1.8rem;
            }
            h2 {
                font-size: 1.5rem;
            }
            form, .message {
                max-width: 100%;
                padding: 20px;
            }
            table {
                width: 100%;
                max-width: 100%;
                font-size: 0.9em;
                display: block;
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
            }
            th, td {
                padding: 10px 8px;
            }
            .button-group {
                flex-direction: column;
                align-items: stretch;
                gap: 10px;
                max-width: 100%;
            }
            .button-group a {
                justify-content: center;
                width: auto;
            }
        }
    </style>
</head>
<body>
<?php include '_navbar.php';  ?>

<h1>Kelola QR Code Peserta</h1>

<div class="button-group">
    <a href="generate_qr.php" class="btn-generate">
        <i class="bi bi-qr-code"></i> Generate QR Code
    </a>
    <a href="form_qr.php" class="btn-manual-input"> <i class="fas fa-keyboard"></i> Input QR Manual
    </a>
</div>

<?php if (isset($error)): ?>
    <div class="message error"><?= htmlspecialchars($error) ?></div>
<?php elseif (isset($success)): ?>
    <div class="message success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="POST" action="">
    <label for="id_peserta">ID Peserta:</label>
    <input type="text" id="id_peserta" name="id_peserta" placeholder="" required autocomplete="off" />

    <label for="qr_token">QR Token (nama file QR tanpa .png):</label>
    <input type="text" id="qr_token" name="qr_token" placeholder="" required autocomplete="off" />

    <button type="submit">Simpan QR Code</button>
</form>

<hr />

<h2>Daftar Data Warga dengan QR Code</h2>

<table>
    <thead>
    <tr>
        <th>NIK Peserta</th> <th>Nama</th>
        <th>Level Peserta</th> <th>Status QR</th>
    </tr>
    </thead>
    <tbody>
    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['nik']) ?></td> <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars(ucfirst($row['level'] ?? 'N/A')) ?></td> <td class="<?= ($row['is_used'] ?? 0) == 1 ? 'status-downloaded' : 'status-not-downloaded' ?>">
                    <?= ($row['is_used'] ?? 0) == 1 ? "Sudah didownload" : "Belum didownload" ?>
                </td>
            </tr>
        <?php endwhile;
    } else { ?>
        <tr>
            <td colspan="4" style="text-align: center;">Tidak ada data peserta ditemukan.</td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
</body>
</html>