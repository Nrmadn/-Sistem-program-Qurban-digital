<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'panitia') {
    header("Location: formlogin.html");
    exit;
}

include "koneksi.php";

$message = '';
$message_type = '';
$informasi_data = [
    'id' => '',
    'tanggal_pelaksanaan' => '',
    'lokasi_pelaksanaan' => '',
    'estimasi_pengambilan_daging' => '',
    'Lokasi_pengambilan' => '', 
    'pesan_tambahan' => ''
];
$is_edit = false;

$all_informasi = [];

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id_to_delete = $_GET['id'];
    $stmt = $koneksi->prepare("DELETE FROM informasi WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);

    if ($stmt->execute()) {
        $message = "Data informasi berhasil dihapus!";
        $message_type = "success";
    } else {
        $message = "Gagal menghapus data informasi: " . $stmt->error;
        $message_type = "danger";
    }
    $stmt->close();
    header("Location: form_informasi.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
    exit;
}

if (isset($_GET['id']) && (!isset($_GET['action']) || $_GET['action'] !== 'delete')) {
    $id = $_GET['id'];
    $stmt = $koneksi->prepare("SELECT * FROM informasi WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $informasi_data = $result->fetch_assoc();
        $is_edit = true; 
    } else {
        $message = "Data informasi tidak ditemukan.";
        $message_type = "danger";
    }
    $stmt->close();
}

$stmt_all = $koneksi->prepare("SELECT * FROM informasi ORDER BY id DESC");
$stmt_all->execute();
$result_all = $stmt_all->get_result();
while ($row = $result_all->fetch_assoc()) {
    $all_informasi[] = $row;
}
$stmt_all->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_pelaksanaan = $_POST['tanggal_pelaksanaan'];
    $lokasi_pelaksanaan = $_POST['lokasi_pelaksanaan'];
    $estimasi_pengambilan_daging = $_POST['estimasi_pengambilan_daging'];
    $Lokasi_pengambilan = $_POST['Lokasi_pengambilan']; 
    $pesan_tambahan = $_POST['pesan_tambahan'];
    $id = $_POST['id'] ?? null; 

    if ($id) {
        $stmt = $koneksi->prepare("UPDATE informasi SET tanggal_pelaksanaan=?, lokasi_pelaksanaan=?, estimasi_pengambilan_daging=?, Lokasi_pengambilan=?, pesan_tambahan=? WHERE id=?"); 
        $stmt->bind_param("sssssi", $tanggal_pelaksanaan, $lokasi_pelaksanaan, $estimasi_pengambilan_daging, $Lokasi_pengambilan, $pesan_tambahan, $id); 
        if ($stmt->execute()) {
            $message = "Data informasi berhasil diperbarui!";
            $message_type = "success";
            header("Location: form_informasi.php?message=" . urlencode($message) . "&type=" . urlencode($message_type)); 
            exit;
        } else {
            $message = "Gagal memperbarui data informasi: " . $stmt->error;
            $message_type = "danger";
        }
        $stmt->close();
    } else {
        $stmt = $koneksi->prepare("INSERT INTO informasi (tanggal_pelaksanaan, lokasi_pelaksanaan, estimasi_pengambilan_daging, Lokasi_pengambilan, pesan_tambahan) VALUES (?, ?, ?, ?, ?)"); 
        $stmt->bind_param("sssss", $tanggal_pelaksanaan, $lokasi_pelaksanaan, $estimasi_pengambilan_daging, $Lokasi_pengambilan, $pesan_tambahan); 
        if ($stmt->execute()) {
            $message = "Data informasi berhasil ditambahkan!";
            $message_type = "success";
            header("Location: form_informasi.php?message=" . urlencode($message) . "&type=" . urlencode($message_type));
            exit;
        } else {
            $message = "Gagal menambahkan data informasi: " . $stmt->error;
            $message_type = "danger";
        }
        $stmt->close();
    }
}

if (isset($_GET['message']) && isset($_GET['type'])) {
    $message = htmlspecialchars($_GET['message']);
    $message_type = htmlspecialchars($_GET['type']);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Informasi - Sistem Qurban</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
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

        html,
        body {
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

        .container {
            flex-grow: 1;
            max-width: 800px;
            margin-top: 2rem;
            margin-bottom: 2rem;
            background-color: var(--card-bg);
            border-radius: 1.5rem;
            box-shadow: 0 10px 30px var(--card-shadow);
            padding: 2rem;
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-green);
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            display: block;
        }

        .form-control,
        .form-select {
            border-radius: 0.75rem;
            padding: 0.65rem 1rem;
            border: 1px solid #ced4da;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-green);
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.25);
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .btn {
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: var(--primary-green);
            border: none;
        }

        .btn-primary:hover {
            background-color: var(--light-green);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(46, 125, 50, 0.2);
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.2);
        }

        .alert {
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .table-informasi {
            margin-top: 3rem;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .table-informasi thead {
            background-color: var(--primary-green);
            color: white;
        }

        .table-informasi th,
        .table-informasi td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            border-color: #e0e0e0;
        }

        .table-informasi tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .table-informasi tbody tr:hover {
            background-color: #f0f4f0;
        }

        .btn-edit-table {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .btn-edit-table:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-1px);
        }

        .btn-delete-table {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
            padding: 0.4rem 0.8rem;
            font-size: 0.85rem;
        }

        .btn-delete-table:hover {
            background-color: #bd2130;
            border-color: #bd2130;
            transform: translateY(-1px);
        }

        @media (max-width: 767.98px) {
            .container {
                margin-top: 1.5rem;
                padding: 1rem;
                border-radius: 1rem;
                max-width: 95%;
            }

            .section-title {
                font-size: 1.6rem;
                margin-bottom: 1.5rem;
            }

            .btn {
                width: 100%;
                margin-bottom: 0.75rem;
            }

            .d-md-flex {
                flex-direction: column;
            }

            .me-md-2 {
                margin-right: 0 !important;
            }

            .table-responsive {
                overflow-x: auto;
            }

            .table-informasi th,
            .table-informasi td {
                font-size: 0.85rem;
                padding: 0.5rem 0.75rem;
            }
        }
    </style>
</head>

<body>

    <?php include '_navbar.php'; ?>

    <div class="container">
        <h2 class="section-title"><i class="fas fa-info-circle me-3"></i>Kelola Informasi Qurban</h2>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form id="informasiForm" action="form_informasi.php" method="POST">
            <input type="hidden" name="id" id="informasi_id"
                value="<?php echo htmlspecialchars($informasi_data['id']); ?>">

            <div class="mb-3">
                <label for="tanggal_pelaksanaan" class="form-label">Tanggal Pelaksanaan</label>
                <input type="date" class="form-control" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan"
                    value="<?php echo htmlspecialchars($informasi_data['tanggal_pelaksanaan'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label for="lokasi_pelaksanaan" class="form-label">Lokasi Pelaksanaan</label>
                <textarea class="form-control" id="lokasi_pelaksanaan" name="lokasi_pelaksanaan" rows="2"
                    required><?php echo htmlspecialchars($informasi_data['lokasi_pelaksanaan'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="estimasi_pengambilan_daging" class="form-label">Estimasi Pengambilan Daging</label>
                <textarea class="form-control" id="estimasi_pengambilan_daging" name="estimasi_pengambilan_daging"
                    rows="2"
                    required><?php echo htmlspecialchars($informasi_data['estimasi_pengambilan_daging'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="Lokasi_pengambilan" class="form-label">Lokasi Pengambilan Daging</label>
                <textarea class="form-control" id="Lokasi_pengambilan" name="Lokasi_pengambilan" rows="2"
                    required><?php echo htmlspecialchars($informasi_data['Lokasi_pengambilan'] ?? ''); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="pesan_tambahan" class="form-label">Pesan Tambahan</label>
                <textarea class="form-control" id="pesan_tambahan" name="pesan_tambahan"
                    rows="3"><?php echo htmlspecialchars($informasi_data['pesan_tambahan'] ?? ''); ?></textarea>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <button type="submit" class="btn btn-primary" id="submitButton">
                    <i class="fas fa-save"></i> Simpan Informasi </button>
                <button type="button" class="btn btn-secondary" id="cancelButton" style="display:none;">
                    <i class="fas fa-times"></i> Batalkan
                </button>
                <a href="daspanitia.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>

        <hr class="my-5">

        <h3 class="section-title" style="font-size: 1.75rem;"><i class="fas fa-list-alt me-2"></i>Daftar Informasi
            Tersedia</h3>

        <?php if (empty($all_informasi)): ?>
            <div class="alert alert-info text-center" role="alert">
                Belum ada data informasi yang tersedia.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover table-informasi">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Lokasi Pelaksanaan</th>
                            <th>Estimasi Pengambilan</th>
                            <th>Lokasi Pengambilan</th>
                            <th>Pesan Tambahan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                            <?php foreach ($all_informasi as $info): ?>
                            <tr data-id="<?php echo htmlspecialchars($info['id'] ?? ''); ?>"
                                data-tanggal="<?php echo htmlspecialchars($info['tanggal_pelaksanaan'] ?? ''); ?>"
                                data-lokasi-pelaksanaan="<?php echo htmlspecialchars($info['lokasi_pelaksanaan'] ?? ''); ?>"
                                data-estimasi-pengambilan="<?php echo htmlspecialchars($info['estimasi_pengambilan_daging'] ?? ''); ?>"
                                data-lokasi-pengambilan="<?php echo htmlspecialchars($info['Lokasi_Pengambilan'] ?? ''); ?>" data-pesan-tambahan="<?php echo htmlspecialchars($info['pesan_tambahan'] ?? ''); ?>">
                                <td><?php echo htmlspecialchars(date('d F Y', strtotime($info['tanggal_pelaksanaan'] ?? ''))); ?></td>
                                <td><?php echo htmlspecialchars($info['lokasi_pelaksanaan'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($info['estimasi_pengambilan_daging'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($info['Lokasi_Pengambilan'] ?? ''); ?></td> <td><?php echo htmlspecialchars($info['pesan_tambahan'] ?? ''); ?></td>
                                <td>
                                    <button type="button" class="btn btn-edit-table btn-sm me-1" onclick="editInformasi(this)">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button type="button" class="btn btn-delete-table btn-sm" onclick="deleteInformasi(<?php echo htmlspecialchars($info['id'] ?? ''); ?>)">
                                        <i class="fas fa-trash-alt"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>
    <script>
        function editInformasi(button) {
            const row = button.closest('tr');
            document.getElementById('informasi_id').value = row.dataset.id;
            document.getElementById('tanggal_pelaksanaan').value = row.dataset.tanggal;
            document.getElementById('lokasi_pelaksanaan').value = row.dataset.lokasiPelaksanaan;
            document.getElementById('estimasi_pengambilan_daging').value = row.dataset.estimasiPengambilan;

            document.getElementById('Lokasi_pengambilan').value = row.dataset.lokasiPengambilan; 

            document.getElementById('pesan_tambahan').value = row.dataset.pesanTambahan; 

            document.getElementById('submitButton').innerHTML = '<i class="fas fa-save"></i> Update Informasi';

            document.getElementById('cancelButton').style.display = 'inline-flex';

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
        document.getElementById('cancelButton').addEventListener('click', function () {
            document.getElementById('informasiForm').reset();
            document.getElementById('informasi_id').value = '';
            document.getElementById('submitButton').innerHTML = '<i class="fas fa-save"></i> Simpan Informasi'; 
            this.style.display = 'none'; 
        });

        function deleteInformasi(id) {
            if (confirm('Anda yakin ingin menghapus informasi ini?')) {
                window.location.href = 'form_informasi.php?action=delete&id=' + id;
            }
        }

        window.onload = function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (!urlParams.has('id')) { 
                document.getElementById('informasiForm').reset();
                document.getElementById('informasi_id').value = '';
                document.getElementById('submitButton').innerHTML = '<i class="fas fa-save"></i> Simpan Informasi';
                document.getElementById('cancelButton').style.display = 'none';
            } else { 
                document.getElementById('submitButton').innerHTML = '<i class="fas fa-save"></i> Update Informasi';
                document.getElementById('cancelButton').style.display = 'inline-flex';
            }
        };
    </script>
</body>

</html>