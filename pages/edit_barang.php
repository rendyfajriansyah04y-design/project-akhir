
<?php

require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();

$pesan = "";

$id = $_GET['id'] ?? $_POST['id'] ?? null;

if (!$id || !ctype_digit((string)$id) || (int)$id < 1) {
    die("ID barang tidak valid.");
}

$barang = $inventaris->getBarangById((int)$id);

if (!$barang) {
    die("Data barang tidak ditemukan.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kode = trim($_POST['kode_barang']);
    $nama = trim($_POST['nama_barang']);
    $kategori = $_POST['kategori'];
    $stok = $_POST['stok'];
    $stokMinimum = $_POST['stok_minimum'];
    $kondisi = $_POST['kondisi'];

    if (
        $kode == "" || $nama == "" || $kategori == "" ||
        $stok === "" || $stokMinimum === "" || $kondisi == ""
    ) {

        $pesan = "Semua kolom wajib diisi!";

    } elseif (
        !ctype_digit((string)$stok) ||
        !ctype_digit((string)$stokMinimum)
    ) {

        $pesan = "Stok harus berupa angka bulat dan tidak boleh negatif!";

    } else {

        try {

            $berhasil = $inventaris->editBarang(
                (int)$id,
                $kode,
                $nama,
                $kategori,
                (int)$stok,
                (int)$stokMinimum,
                $kondisi
            );

            if ($berhasil) {
                header("Location: ../index.php?status=edit");
                exit;
            }

        } catch (PDOException $e) {

            $pesan = "Gagal mengubah data. Pastikan kode barang tidak digunakan barang lain.";

        }
    }

    $barang['kode_barang'] = $kode;
    $barang['nama_barang'] = $nama;
    $barang['kategori'] = $kategori;
    $barang['stok'] = $stok;
    $barang['stok_minimum'] = $stokMinimum;
    $barang['kondisi'] = $kondisi;
}

$kategoriList = [
    "Elektronik",
    "Aksesoris",
    "Furniture",
    "Perlengkapan Kantor",
    "Alat Kebersihan",
    "Peralatan Lainnya"
];

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Edit Barang - InventoCare</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #F4F7FC;
            font-family: 'Inter', sans-serif;
            color: #172B4D;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #102A56;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 23px;
            font-weight: 800;
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #B8C7E0;
            padding: 0 12px;
            margin-bottom: 35px;
        }

        .menu-label {
            font-size: 10px;
            color: #91A6C8;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .nav-link {
            display: block;
            color: #D5E0F0;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 13px;
            transition: 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #155EEF;
            color: white;
        }

        .main {
            margin-left: 250px;
            min-height: 100vh;
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #E5EAF2;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 35px;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 700;
        }

        .profile {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #EFF6FF;
            color: #155EEF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
        }

        .content {
            padding: 32px 35px;
            max-width: 1150px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #64748B;
            margin-bottom: 12px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin: 0 0 7px;
            color: #172B4D;
        }

        .page-heading p {
            color: #64748B;
            font-size: 13px;
            margin: 0;
        }

        .form-card {
            background: white;
            border: 1px solid #E5EAF2;
            border-radius: 14px;
            padding: 28px;
            max-width: 850px;
            box-shadow: 0 3px 12px rgba(16, 42, 86, 0.04);
        }

        .form-card h2 {
            font-size: 17px;
            margin: 0 0 7px;
        }

        .form-description {
            color: #64748B;
            font-size: 12px;
            margin: 0 0 25px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #344563;
        }

        input,
        select {
            width: 100%;
            height: 43px;
            padding: 0 13px;
            border: 1px solid #DCE3ED;
            border-radius: 8px;
            background: white;
            color: #172B4D;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #155EEF;
            box-shadow: 0 0 0 3px #155EEF18;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 27px;
            padding-top: 22px;
            border-top: 1px solid #E5EAF2;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 12px 19px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #155EEF;
            color: white;
        }

        .btn-primary:hover {
            background: #1049C7;
        }

        .btn-secondary {
            background: #F1F5F9;
            color: #475569;
        }

        .btn-secondary:hover {
            background: #E2E8F0;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 12px;
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .brand {
                font-size: 15px;
                padding: 0;
                text-align: center;
            }

            .brand-subtitle,
            .menu-label {
                display: none;
            }

            .nav-link {
                font-size: 0;
                text-align: center;
                padding: 14px 5px;
            }

            .main {
                margin-left: 75px;
            }

            .content {
                padding: 22px 15px;
            }

            .topbar {
                padding: 0 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">InventoCare</div>
    <div class="brand-subtitle">Inventory Management System</div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="../index.php" class="nav-link">Dashboard</a>
    <a href="barang.php" class="nav-link active">Data Barang</a>
    <a href="tambah_barang.php" class="nav-link">Tambah Barang</a>
    <a href="transaksi.php" class="nav-link">Transaksi</a>
    <a href="riwayat_transaksi.php" class="nav-link">Riwayat Transaksi</a>
    <a href="laporan.php" class="nav-link">Laporan</a>

</aside>

<div class="main">

    <header class="topbar">
        <div class="topbar-title">Edit Barang</div>
        <div class="profile">IC</div>
    </header>

    <main class="content">

        <div class="breadcrumb">Dashboard / Data Barang / Edit Barang</div>

        <div class="page-heading">
            <h1>Edit Barang</h1>
            <p>Perbarui informasi barang yang tersimpan dalam sistem.</p>
        </div>

        <section class="form-card">

            <h2>Informasi Barang</h2>
            <p class="form-description">
                Periksa kembali data barang sebelum menyimpan perubahan.
            </p>

            <?php if ($pesan != ""): ?>
                <div class="alert">
                    <?= htmlspecialchars($pesan); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="id" value="<?= (int)$id; ?>">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Kode Barang</label>
                        <input
                            type="text"
                            name="kode_barang"
                            value="<?= htmlspecialchars((string)$barang['kode_barang']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input
                            type="text"
                            name="nama_barang"
                            value="<?= htmlspecialchars((string)$barang['nama_barang']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" required>
                            <?php foreach ($kategoriList as $item): ?>
                                <option value="<?= htmlspecialchars($item); ?>"
                                    <?= $barang['kategori'] == $item ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($item); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Stok</label>
                        <input
                            type="number"
                            name="stok"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars((string)$barang['stok']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Stok Minimum</label>
                        <input
                            type="number"
                            name="stok_minimum"
                            min="0"
                            step="1"
                            value="<?= htmlspecialchars((string)$barang['stok_minimum']); ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Kondisi Barang</label>
                        <select name="kondisi" required>
                            <?php foreach (["Baik", "Rusak Ringan", "Rusak Berat"] as $item): ?>
                                <option value="<?= htmlspecialchars($item); ?>"
                                    <?= $barang['kondisi'] == $item ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($item); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="barang.php" class="btn btn-secondary">
                        Batal
                    </a>
                </div>

            </form>

        </section>

    </main>

</div>

</body>
</html>
