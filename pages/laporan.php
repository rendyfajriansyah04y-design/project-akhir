
<?php

require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();

$daftarBarang = $inventaris->getSemuaBarang();
$totalBarang = $inventaris->getJumlahBarang();
$stokMenipis = $inventaris->getBarangStokMenipis();

$totalStok = 0;
$totalBaik = 0;
$totalRusakRingan = 0;
$totalRusakBerat = 0;

foreach ($daftarBarang as $barang) {
    $totalStok += (int) $barang['stok'];

    if ($barang['kondisi'] === 'Baik') {
        $totalBaik++;
    } elseif ($barang['kondisi'] === 'Rusak Ringan') {
        $totalRusakRingan++;
    } elseif ($barang['kondisi'] === 'Rusak Berat') {
        $totalRusakBerat++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventaris - SiTARA</title>
    <link rel="stylesheet" href="../assets/css/style.css">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #F4F7FC;
            font-family: Inter, Arial, sans-serif;
            color: #172B4D;
        }

        .sitara-layout { display: flex; min-height: 100vh; }

        .sitara-sidebar {
            width: 250px;
            min-height: 100vh;
            background: #102A56;
            color: white;
            padding: 28px 18px;
            flex-shrink: 0;
        }

        .sitara-brand {
            font-size: 25px;
            font-weight: 800;
            margin: 0 0 38px 12px;
        }

        .sitara-brand span { color: #70A5FF; }

        .menu-title {
            color: #A9BBD8;
            font-size: 11px;
            margin: 25px 12px 12px;
            letter-spacing: 1px;
        }

        .sitara-sidebar a {
            display: block;
            color: #DCE6F5;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .sitara-sidebar a:hover,
        .sitara-sidebar a.active {
            background: #244779;
            color: white;
        }

        .sitara-main { flex: 1; min-width: 0; }

        .sitara-topbar {
            height: 76px;
            background: white;
            border-bottom: 1px solid #E5EAF2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .sitara-profile {
            background: #EFF6FF;
            color: #155EEF;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .sitara-content { padding: 32px 35px; }

        .sitara-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .sitara-heading h1 {
            font-size: 26px;
            margin: 0 0 8px;
        }

        .sitara-heading p {
            color: #64748B;
            margin: 0;
        }

        .sitara-button {
            background: #155EEF;
            color: white;
            border: none;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .sitara-button:hover {
            background: #1049C7;
            color: white;
        }

        .sitara-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .sitara-stat {
            background: white;
            padding: 22px;
            border: 1px solid #E5EAF2;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(16,42,86,.04);
        }

        .sitara-stat p {
            color: #64748B;
            margin: 0 0 12px;
            font-size: 13px;
        }

        .sitara-stat h2 {
            margin: 0;
            font-size: 27px;
        }

        .sitara-panel {
            background: white;
            border: 1px solid #E5EAF2;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(16,42,86,.04);
        }

        .sitara-panel h3 {
            margin: 0 0 8px;
            font-size: 18px;
        }

        .sitara-description {
            color: #64748B;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .condition-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #E9EDF4;
            font-size: 14px;
        }

        .condition-item:last-child { border-bottom: none; }

        .condition-count { font-weight: 700; }

        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-baik { background: #DCFCE7; color: #15803D; }
        .status-ringan { background: #FEF3C7; color: #B45309; }
        .status-berat { background: #FEE2E2; color: #B91C1C; }

        .table-wrap { overflow-x: auto; }

        .sitara-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
            font-size: 14px;
        }

        .sitara-table th {
            background: #F4F7FC;
            color: #475569;
            text-align: left;
            padding: 15px 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .sitara-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #E9EDF4;
        }

        .sitara-table tr:hover td { background: #FAFCFF; }

        .empty-state {
            text-align: center;
            color: #64748B;
            padding: 35px !important;
        }

        .sitara-footer {
            color: #64748B;
            font-size: 12px;
            margin-top: 25px;
        }

        @media print {
            .sitara-sidebar,
            .sitara-topbar,
            .no-print {
                display: none !important;
            }

            .sitara-content {
                padding: 0;
            }

            body { background: white; }

            .sitara-panel,
            .sitara-stat {
                box-shadow: none;
                break-inside: avoid;
            }
        }

        @media(max-width: 1000px) {
            .sitara-stats { grid-template-columns: repeat(2, 1fr); }
        }

        @media(max-width: 700px) {
            .sitara-sidebar {
                width: 75px;
                padding: 20px 8px;
            }

            .sitara-brand {
                font-size: 17px;
                margin-left: 3px;
            }

            .sitara-sidebar a {
                font-size: 11px;
                padding: 10px 5px;
            }

            .menu-title {
                font-size: 9px;
                margin-left: 3px;
            }

            .sitara-content { padding: 22px 15px; }
            .sitara-topbar { padding: 0 15px; }
            .sitara-stats { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<div class="sitara-layout">

    <aside class="sitara-sidebar">

        <div class="sitara-brand">Si<span>TARA</span></div>

        <div class="menu-title">MENU UTAMA</div>

        <a href="../index.php">Dashboard</a>
        <a href="barang.php">Data Barang</a>
        <a href="tambah_barang.php">Tambah Barang</a>
        <a href="transaksi.php">Transaksi Barang</a>
        <a href="riwayat_transaksi.php">Riwayat Transaksi</a>
        <a href="laporan.php" class="active">Laporan Inventaris</a>

    </aside>

    <main class="sitara-main">

        <header class="sitara-topbar">
            <strong>Laporan Inventaris</strong>
            <div class="sitara-profile">ST</div>
        </header>

        <section class="sitara-content">

            <div class="sitara-heading">
                <div>
                    <h1>Laporan Inventaris</h1>
                    <p>Ringkasan data, jumlah stok, dan kondisi inventaris barang.</p>
                </div>

                <button onclick="window.print()" class="sitara-button no-print">
                    Cetak Laporan
                </button>
            </div>

            <div class="sitara-stats">

                <div class="sitara-stat">
                    <p>Total Jenis Barang</p>
                    <h2><?= $totalBarang; ?></h2>
                </div>

                <div class="sitara-stat">
                    <p>Total Stok</p>
                    <h2><?= $totalStok; ?></h2>
                </div>

                <div class="sitara-stat">
                    <p>Stok Menipis</p>
                    <h2 style="color:#DC4545;">
                        <?= count($stokMenipis); ?>
                    </h2>
                </div>

                <div class="sitara-stat">
                    <p>Kondisi Baik</p>
                    <h2 style="color:#16A36A;">
                        <?= $totalBaik; ?>
                    </h2>
                </div>

            </div>

            <div class="sitara-panel">

                <h3>Ringkasan Kondisi Barang</h3>

                <p class="sitara-description">
                    Jumlah barang berdasarkan kondisi saat ini.
                </p>

                <div class="condition-item">
                    <span class="status status-baik">Baik</span>
                    <span class="condition-count" style="color:#16A36A;">
                        <?= $totalBaik; ?> barang
                    </span>
                </div>

                <div class="condition-item">
                    <span class="status status-ringan">Rusak Ringan</span>
                    <span class="condition-count" style="color:#D97706;">
                        <?= $totalRusakRingan; ?> barang
                    </span>
                </div>

                <div class="condition-item">
                    <span class="status status-berat">Rusak Berat</span>
                    <span class="condition-count" style="color:#DC4545;">
                        <?= $totalRusakBerat; ?> barang
                    </span>
                </div>

            </div>

            <div class="sitara-panel">

                <h3>Daftar Inventaris Barang</h3>

                <p class="sitara-description">
                    Rincian seluruh barang yang tercatat dalam sistem.
                </p>

                <div class="table-wrap">

                    <table class="sitara-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarBarang)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarBarang as $barang): ?>

                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($barang['kode_barang']); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['nama_barang']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['kategori']); ?>
                                        </td>

                                        <td>
                                            <strong><?= (int) $barang['stok']; ?></strong>
                                        </td>

                                        <td>
                                            <?php if ($barang['kondisi'] === 'Baik'): ?>
                                                <span class="status status-baik">Baik</span>
                                            <?php elseif ($barang['kondisi'] === 'Rusak Ringan'): ?>
                                                <span class="status status-ringan">Rusak Ringan</span>
                                            <?php else: ?>
                                                <span class="status status-berat">Rusak Berat</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="6" class="empty-state">
                                        Belum ada data barang.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="sitara-footer">
                SiTARA — Sistem Informasi Tata Barang
            </div>

        </section>

    </main>

</div>

</body>
</html>
