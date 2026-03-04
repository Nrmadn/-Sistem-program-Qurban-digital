<?php
include 'koneksi.php';

session_start();
if (!isset($_SESSION['level']) || $_SESSION['level'] !== 'admin') {
    header('Location: formlogin.php');
    exit();
}

$username_to_edit = '';
$user_data = null;
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $original_username = $_POST['original_username'] ?? '';
    $namalengkap = $_POST['namalengkap'] ?? '';
    $nik = $_POST['nik'] ?? '';
    $level = $_POST['level'] ?? '';
    $id_peserta = $_POST['id_peserta'] ?? '';

    if (empty($original_username) || empty($namalengkap) || empty($level)) {
        $message = 'Data tidak lengkap.';
        $message_type = 'danger';
        $username_to_edit = $original_username;
    } else {
        $original_username = mysqli_real_escape_string($koneksi, $original_username);
        $namalengkap = mysqli_real_escape_string($koneksi, $namalengkap);
        $nik = mysqli_real_escape_string($koneksi, $nik);
        $level = mysqli_real_escape_string($koneksi, $level);
        $id_peserta_db = ($id_peserta === '') ? 'NULL' : (int)$id_peserta;

        $query = "UPDATE register SET
                    namalengkap = '$namalengkap',
                    nik = '$nik',
                    level = '$level',
                    id_peserta = $id_peserta_db
                  WHERE username = '$original_username'";

        if (mysqli_query($koneksi, $query)) {
            header('Location: tampilregister.php?status=success');
            exit();
        } else {
            $message = 'Gagal mengupdate data: ' . mysqli_error($koneksi);
            $message_type = 'danger';
            $username_to_edit = $original_username;
        }
    }
}

if (isset($_GET['username']) || ($user_data === null && $username_to_edit !== '')) {
    $current_username = mysqli_real_escape_string($koneksi, $_GET['username'] ?? $username_to_edit);

    $query_user_data = mysqli_query($koneksi, "
        SELECT
            r.username,
            r.namalengkap,
            r.nik,
            r.level,
            r.id_peserta,
            w.nama AS nama_warga_terkait
        FROM
            register r
        LEFT JOIN
            warga w ON r.nik = w.nik
        WHERE
            r.username = '$current_username'
    ");
    $user_data = mysqli_fetch_assoc($query_user_data);

    if (!$user_data) {
        header('Location: tampilregister.php?status=error&message=Pengguna tidak ditemukan.');
        exit();
    }
} else {
    header('Location: tampilregister.php?status=error&message=Username tidak spesifik.');
    exit();
}

$query_warga_options = mysqli_query($koneksi, "SELECT nik, nama FROM warga ORDER BY nama ASC");
$warga_options = [];
while ($w_row = mysqli_fetch_assoc($query_warga_options)) {
    $warga_options[] = $w_row;
}

$query_peserta_options = mysqli_query($koneksi, "
    SELECT
        p.id_peserta,
        p.nik,
        p.level,
        w.nama AS nama_peserta
    FROM
        peserta p
    LEFT JOIN
        warga w ON p.nik = w.nik
    ORDER BY p.id_peserta ASC
");
$peserta_options = [];
while ($row_p = mysqli_fetch_assoc($query_peserta_options)) {
    $peserta_options[] = $row_p;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pengguna: <?= htmlspecialchars($user_data['username']) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to bottom, #e9f7ef, #d4efdf);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: 70px;
            font-family: 'Poppins', sans-serif;
            color: #37474f;
        }
        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            margin-top: 40px;
            margin-bottom: 40px;
            flex-grow: 1;
        }
        h3 {
            color: #2e7d32;
            font-weight: 700;
            margin-bottom: 2rem;
            text-align: center;
            font-size: 2.2rem;
        }
        .form-label {
            font-weight: 500;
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
        .btn-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.2);
        }
        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
        }
    </style>
</head>
<body>
<?php include '_navbar.php'; ?>

<div class="container">
    <h3><i class="fas fa-edit me-2"></i>Edit Pengguna: <?= htmlspecialchars($user_data['username']) ?></h3>

    <?php if ($message): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="edit_register.php" method="POST">
        <input type="hidden" name="original_username" value="<?= htmlspecialchars($user_data['username']) ?>">

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="<?= htmlspecialchars($user_data['username']) ?>" readonly>
            <div class="form-text">Username tidak dapat diubah.</div>
        </div>

        <div class="mb-3">
            <label for="namalengkap" class="form-label">Nama Lengkap User</label>
            <input type="text" class="form-control" id="namalengkap" name="namalengkap" value="<?= htmlspecialchars($user_data['namalengkap']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="nik" class="form-label">NIK (Warga)</label>
            <select class="form-select" id="nik" name="nik">
                <option value="">-- Pilih NIK --</option>
                <?php foreach ($warga_options as $w_opt) : ?>
                    <option value="<?= htmlspecialchars($w_opt['nik']) ?>"
                        <?= ($w_opt['nik'] == $user_data['nik']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($w_opt['nik']) ?> - <?= htmlspecialchars($w_opt['nama']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text">Nama Warga Terkait Saat Ini: **<?= htmlspecialchars($user_data['nama_warga_terkait'] ?? '-') ?>**</div>
        </div>

        <div class="mb-3">
            <label for="level" class="form-label">Level</label>
            <select class="form-select" id="level" name="level" required>
                <option value="admin" <?= ($user_data['level'] == 'admin') ? 'selected' : '' ?>>🤵‍♂️ Admin</option>
                <option value="panitia" <?= ($user_data['level'] == 'panitia') ? 'selected' : '' ?>>👤 Panitia</option>
                <option value="warga" <?= ($user_data['level'] == 'warga') ? 'selected' : '' ?>>👥 Warga</option>
                <option value="berqurban" <?= ($user_data['level'] == 'berqurban') ? 'selected' : '' ?>>🐄 Berqurban</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="id_peserta" class="form-label">ID Peserta</label>
            <select class="form-select" id="id_peserta" name="id_peserta">
                <option value="">-- Pilih ID Peserta (Kosongkan jika tidak terkait) --</option>
                <?php foreach ($peserta_options as $p_opt) : ?>
                    <option value="<?= htmlspecialchars($p_opt['id_peserta']) ?>"
                        <?= ($p_opt['id_peserta'] == $user_data['id_peserta']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p_opt['id_peserta']) ?> - <?= htmlspecialchars($p_opt['nik']) ?> - <?= htmlspecialchars($p_opt['nama_peserta'] ?? 'N/A') ?> (Level: <?= htmlspecialchars($p_opt['level'] ?? 'N/A') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="form-text">Kosongkan jika pengguna ini tidak terkait dengan peserta kurban.</div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan Perubahan</button>
            <a href="tampilregister.php" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Batal</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>

</body>
</html>