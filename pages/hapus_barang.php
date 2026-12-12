
<?php

require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id || !ctype_digit((string)$id) || (int)$id < 1) {
    die("ID barang tidak valid.");
}

$barang = $inventaris->getBarangById((int)$id);

if (!$barang) {
    die("Data barang tidak ditemukan.");
}

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        $berhasil = $inventaris->hapusBarang((int)$id);

        if ($berhasil) {
            header("Location: ../index.php?status=hapus");
            exit;
        }

    } catch (PDOException $e) {

        $pesan = "Barang tidak dapat dihapus karena memiliki riwayat transaksi.";

    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hapus Barang - InventoCare</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        body {
            background: #F4F7FC;
            font-family: 'Inter', sans-serif;
            margin: 0;
            color: #172B4D;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #102A56;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 38px;
            padding-left: 12px;
        }

        .brand span {
            color: #60A5FA;
        }

        .menu-title {
            color: #A9BCD8;
            font-size: 11px;
            font-weight: 600;
            padding: 0 12px;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #D5E1F2;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover {
            background: #155EEF;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .profile {
            background: white;
            padding: 9px 15px;
            border-radius: 10px;
            font-weight: 600;
            color: #155EEF;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        }

        .page-title {
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .page-description {
            color: #64748B;
            font-size: 14px;
        }

        .confirmation-card {
            background: white;
            max-width: 650px;
            margin: 35px auto;
            padding: 32px;
            border: 1px solid #E5EAF2;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(16,42,86,0.06);
        }

        .warning-icon {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #FEE2E2;
            color: #DC2626;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .warning-box {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            padding: 15px;
            border-radius: 9px;
            font-size: 13px;
            line-height: 1.6;
            margin: 20px 0;
        }

        .detail-box {
            background: #F8FAFC;
            border: 1px solid #E5EAF2;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 25px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #E5EAF2;
            font-size: 13px;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #64748B;
        }

        .detail-value {
            font-weight: 600;
            text-align: right;
            color: #172B4D;
        }

        .btn-delete {
            background: #DC2626;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #B91C1C;
        }

        .btn-cancel {
            display: inline-block;
            text-decoration: none;
            background: #E2E8F0;
            color: #334155;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-cancel:hover {
            background: #CBD5E1;
            color: #172B4D;
        }

        .error-message {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
            border-radius: 8px;
            padding: 13px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }

            .confirmation-card {
                padding: 22px;
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            Invento<span>Care</span>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="../index.php">Dashboard</a>
        <a href="barang.php">Data Barang</a>
        <a href="tambah_barang.php">Tambah Barang</a>
        <a href="transaksi.php">Transaksi</a>
        <a href="riwayat_transaksi.php">Riwayat Transaksi</a>
        <a href="laporan.php">Laporan</a>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">

            <div>
                <h6 class="mb-1 fw-bold">InventoCare Management</h6>
                <small class="text-muted">Sistem Informasi Inventaris</small>
            </div>

            <div class="profile">IC</div>

        </div>

        <div>
            <h2 class="page-title">Konfirmasi Hapus Barang</h2>
            <p class="page-description">
                Periksa kembali informasi barang sebelum melakukan penghapusan.
            </p>
        </div>

        <!-- KONFIRMASI -->
        <div class="confirmation-card">

            <div class="warning-icon">!</div>

            <h4 class="fw-bold mb-2">Hapus Barang Ini?</h4>

            <p class="text-muted" style="font-size:14px;">
                Apakah Anda yakin ingin menghapus barang berikut dari sistem InventoCare?
            </p>

            <div class="warning-box">
                <strong>Perhatian:</strong>
                Data barang yang berhasil dihapus tidak dapat dikembalikan.
                Pastikan Anda sudah memeriksa informasi barang sebelum melanjutkan.
            </div>

            <!-- DETAIL BARANG -->
            <div class="detail-box">

                <div class="detail-row">
                    <span class="detail-label">Kode Barang</span>
                    <span class="detail-value">
                        <?php echo htmlspecialchars($barang['kode_barang']); ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Nama Barang</span>
                    <span class="detail-value">
                        <?php echo htmlspecialchars($barang['nama_barang']); ?>
                    </span>
                </div>

                <div class="detail-row">
                    <span class="detail-label">Kategori</span>
                    <span class="detail-value">
                        <?php echo htmlspecialchars($barang['kategori']); ?>
                    </span>
                </div>

            </div>

            <?php if ($pesan != ""): ?>

                <div class="error-message">
                    <?php echo htmlspecialchars($pesan); ?>
                </div>

            <?php endif; ?>

            <!-- FORM HAPUS -->
            <form method="POST"
                  onsubmit="return confirm('Apakah Anda benar-benar yakin ingin menghapus barang ini?');">

                <input type="hidden" name="id" value="<?php echo (int)$id; ?>">

                <div class="d-flex flex-wrap gap-2">

                    <button type="submit" class="btn-delete">
                        Ya, Hapus Barang
                    </button>

                    <a href="../index.php" class="btn-cancel">
                        Batal
                    </a>

                </div>

            </form>

        </div>

    </main>

</body>
</html>
