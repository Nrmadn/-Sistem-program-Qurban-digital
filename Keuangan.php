<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] !== 'admin') {
    header("Location: formlogin.html");
    exit;
}
include 'koneksi.php';

/**
 * Mengambil opsi dropdown peserta yang difilter berdasarkan jenis transaksi.
 * Hanya akan mengambil peserta non-ID 0 dari database.
 * Opsi ID 0 ('Administrator Transaksi') akan ditambahkan di JavaScript.
 *
 * @param mysqli $koneksi Objek koneksi database.
 * @param string|null $jenis_transaksi 'pemasukan', 'pengeluaran', atau null untuk default.
 * @return string HTML <option> tags.
 */
function getFilteredPesertaOptions($koneksi, $jenis_transaksi = null) {
    $options = '<option value="">-- Pilih Peserta --</option>';
    
    // Filter untuk mengecualikan id_peserta = 0 dan mengatur level yang relevan
    $where_clause = " WHERE p.id_peserta != 0 "; 

    if ($jenis_transaksi === 'pemasukan') {
        $where_clause .= " AND p.level = 'berqurban'";
    } elseif ($jenis_transaksi === 'pengeluaran') {
        // Untuk pengeluaran, kita akan menyertakan peserta berqurban dan admin (jika ada)
        // Opsi Admin Transaksi (ID 0) akan ditambahkan di JavaScript.
        $where_clause .= " AND p.level IN ('berqurban', 'admin')"; 
    }
    // Jika $jenis_transaksi null atau tidak dikenal, akan menampilkan semua peserta non-0.

    $query_peserta = "SELECT p.id_peserta, p.level, w.nama, w.nik 
                      FROM peserta p 
                      JOIN warga w ON p.nik = w.nik " 
                      . $where_clause . 
                      " ORDER BY w.nama ASC";
    
    $stmt_peserta = mysqli_prepare($koneksi, $query_peserta);

    if ($stmt_peserta) {
        mysqli_stmt_execute($stmt_peserta);
        $result_peserta = mysqli_stmt_get_result($stmt_peserta);

        if ($result_peserta) {
            while ($row_peserta = mysqli_fetch_assoc($result_peserta)) {
                $options .= '<option value="' . htmlspecialchars($row_peserta['id_peserta']) . '">' .
                            htmlspecialchars("ID: " . $row_peserta['id_peserta'] . 
                                             " - " . $row_peserta['nama'] . 
                                             " (NIK: " . $row_peserta['nik'] . 
                                             " - " . ucfirst($row_peserta['level']) . ")") .
                            '</option>';
            }
            mysqli_free_result($result_peserta);
        }
        mysqli_stmt_close($stmt_peserta);
    } else {
        $options = '<option value="">Error: ' . mysqli_error($koneksi) . '</option>';
    }
    return $options;
}

// Bagian ini menangani permintaan AJAX untuk memperbarui dropdown peserta
if (isset($_POST['action']) && $_POST['action'] == 'get_filtered_peserta') {
    $jenis_transaksi = $_POST['jenis_transaksi'] ?? '';
    echo getFilteredPesertaOptions($koneksi, $jenis_transaksi);
    exit; // Penting: hentikan eksekusi setelah mengirim respons AJAX
}

$perlengkapan_data = mysqli_query($koneksi, "SELECT * FROM perlengkapan ORDER BY nama_perlengkapan ASC");
$perlengkapan_array = [];
if ($perlengkapan_data) {
    while ($row = mysqli_fetch_assoc($perlengkapan_data)) {
        $perlengkapan_array[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Keuangan Qurban</title>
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
            position: relative;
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
            margin-top: 0;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select,
        textarea.form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            border: 1.8px solid #ccc;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus,
        textarea.form-control:focus {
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
            width: 100%;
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
        <h3 class="mb-4">🧾 Form Input Keuangan Qurban</h3>

        <form action="simpan_keuangan.php" method="POST">
            <div class="mb-3">
                <label for="jenis_transaksi" class="form-label">Jenis Transaksi</label>
                <select name="jenis_transaksi" id="jenis_transaksi" class="form-select" required>
                    <option value="">-- Pilih Jenis Transaksi --</option>
                    <option value="pemasukan">Pemasukan</option>
                    <option value="pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="id_peserta" class="form-label">Peserta</label>
                <select name="id_peserta" id="id_peserta" class="form-select" required>
                    <?php echo getFilteredPesertaOptions($koneksi);?>
                </select>
            </div>

            <div class="mb-3" id="perlengkapan_section" style="display: none;">
                <label for="id_perlengkapan" class="form-label">Perlengkapan (Opsional untuk Pengeluaran)</label>
                <select name="id_perlengkapan" id="id_perlengkapan" class="form-select">
                    <option value="">-- Pilih Perlengkapan  --</option>
                    <?php foreach ($perlengkapan_array as $row_perlengkapan) : ?>
                        <option value="<?= htmlspecialchars($row_perlengkapan['id_perlengkapan']); ?>" data-harga="<?= htmlspecialchars($row_perlengkapan['harga']); ?>">
                            <?= "ID: " . htmlspecialchars($row_perlengkapan['id_perlengkapan']) . " - " . htmlspecialchars($row_perlengkapan['nama_perlengkapan']) . " (Rp " . number_format($row_perlengkapan['harga'], 0, ',', '.') . ")" ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan Transaksi</label>
                <textarea name="keterangan" id="keterangan" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah (Rp)</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" min="0" required>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="tampil_keuangan.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://kit.fontawesome.com/a2d9d5a74f.js" crossorigin="anonymous"></script>

    <script>
        const perlengkapanData = <?= json_encode($perlengkapan_array); ?>;

        $(document).ready(function() {
            const jenisTransaksiSelect = $('#jenis_transaksi');
            const idPesertaSelect = $('#id_peserta');
            const idPerlengkapanSelect = $('#id_perlengkapan');
            const jumlahInput = $('#jumlah');
            const keteranganTextarea = $('#keterangan');
            const perlengkapanSection = $('#perlengkapan_section');

            function updatePesertaDropdown(jenis) {
                $.ajax({
                    url: '', 
                    type: 'POST',
                    data: {
                        action: 'get_filtered_peserta',
                        jenis_transaksi: jenis
                    },
                    success: function(response) {
                        let options = response;
                        if (jenis === 'pengeluaran') {
                        }
                        idPesertaSelect.html(options);
                    },
                    error: function() {
                        idPesertaSelect.html('<option value="">Gagal memuat peserta</option>');
                    }
                });
            }

            function handleFormVisibility() {
                const selectedJenis = jenisTransaksiSelect.val();
                
                // Reset semua field ke kondisi awal sebelum logika spesifik jenis
                idPesertaSelect.val(''); 
                idPesertaSelect.prop('disabled', false);
                idPesertaSelect.prop('required', true); 

                idPerlengkapanSelect.val('');
                idPerlengkapanSelect.prop('disabled', false); // Default tidak disabled
                idPerlengkapanSelect.prop('required', false); // Default tidak wajib

                jumlahInput.val('');
                jumlahInput.prop('readonly', false);
                keteranganTextarea.val('');
                keteranganTextarea.prop('required', true);

                if (selectedJenis === 'pemasukan') {
                    perlengkapanSection.hide();
                    idPerlengkapanSelect.prop('disabled', true); // Nonaktifkan perlengkapan
                    idPerlengkapanSelect.prop('required', false); // Tidak wajib

                    updatePesertaDropdown('pemasukan'); // Muat peserta berqurban saja
                    
                } else if (selectedJenis === 'pengeluaran') {
                    perlengkapanSection.show();
                    idPerlengkapanSelect.prop('disabled', false); // Aktifkan perlengkapan
                    idPerlengkapanSelect.prop('required', false); // ***PENTING: Tidak wajib diisi***

                    updatePesertaDropdown('pengeluaran'); // Muat peserta (termasuk opsi admin)
                    
                } else { // Jika belum dipilih atau jenis tidak dikenal
                    perlengkapanSection.hide();
                    idPerlengkapanSelect.prop('disabled', true);
                    idPerlengkapanSelect.prop('required', false);
                    updatePesertaDropdown(''); // Muat semua peserta (kecuali ID 0)
                }
            }

            jenisTransaksiSelect.on('change', handleFormVisibility);

            idPerlengkapanSelect.on('change', function() {
                const selectedPerlengkapanId = $(this).val();
                
                // Pastikan ini hanya berlaku jika jenis transaksi adalah pengeluaran
                if (jenisTransaksiSelect.val() === 'pengeluaran') {
                    if (selectedPerlengkapanId) {
                        // Jika perlengkapan dipilih
                        const selectedPerlengkapan = perlengkapanData.find(item => item.id_perlengkapan == selectedPerlengkapanId);
                        if (selectedPerlengkapan) {
                            jumlahInput.val(selectedPerlengkapan.harga);
                            jumlahInput.prop('readonly', true);
                            keteranganTextarea.val('Pembelian alat perlengkapan: ' + selectedPerlengkapan.nama_perlengkapan);
                            // Keterangan tetap required
                            keteranganTextarea.prop('required', true); 
                        }
                    } else {
                        // Jika perlengkapan tidak dipilih (opsi kosong)
                        jumlahInput.val('');
                        jumlahInput.prop('readonly', false); // Kembali ke bisa diedit
                        keteranganTextarea.val('');
                        keteranganTextarea.prop('required', true); // Kembali ke wajib
                    }
                }
                // Jika jenis transaksi bukan pengeluaran, perubahan ini tidak relevan
            });

            // Inisialisasi form saat halaman dimuat
            handleFormVisibility();
        });
    </script>
</body>

</html>
<?php
// Pastikan statement dan koneksi ditutup setelah semua output
if (isset($stmt_peserta)) mysqli_stmt_close($stmt_peserta);
mysqli_close($koneksi);
?>