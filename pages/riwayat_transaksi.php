
<?php

require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();
$daftarTransaksi = $inventaris->getSemuaTransaksi();

$totalTransaksi = count($daftarTransaksi);
$totalMasuk = 0;
$totalKeluar = 0;

foreach ($daftarTransaksi as $transaksi) {
    if ($transaksi['jenis'] === 'masuk') {
        $totalMasuk++;
    } else {
        $totalKeluar++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - SiTARA</title>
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

        .sitara-menu-title {
            color: #A9BBD8;
            font-size: 11px;
            margin: 25px 12px 12px;
            text-transform: uppercase;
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

        .sitara-heading h1 { font-size: 26px; margin: 0 0 8px; }

        .sitara-heading p { color: #64748B; margin: 0; }

        .sitara-button {
            background: #155EEF;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .sitara-button:hover { background: #1049C7; color: white; }

        .sitara-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .sitara-stat {
            background: white;
            padding: 23px;
            border: 1px solid #E5EAF2;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(16,42,86,.04);
        }

        .sitara-stat p { color: #64748B; margin: 0 0 12px; font-size: 14px; }
        .sitara-stat h2 { margin: 0; font-size: 28px; }

        .sitara-panel {
            background: white;
            border: 1px solid #E5EAF2;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(16,42,86,.04);
        }

        .sitara-panel h3 { margin: 0 0 20px; font-size: 18px; }

        .sitara-table-wrap { overflow-x: auto; }

        .sitara-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
            font-size: 14px;
        }

        .sitara-table th {
            background: #F4F7FC;
            color: #475569;
            text-align: left;
            padding: 15px 13px;
            font-weight: 600;
        }

        .sitara-table td {
            padding: 15px 13px;
            border-bottom: 1px solid #E9EDF4;
        }

        .sitara-table tr:hover td { background: #FAFCFF; }

        .sitara-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-masuk { background: #E7F8EF; color: #16834D; }
        .badge-keluar { background: #FDEBEC; color: #CF343D; }

        .sitara-empty {
            text-align: center;
            color: #64748B;
            padding: 35px !important;
        }

        @media(max-width: 850px) {
            .sitara-sidebar { width: 190px; }
            .sitara-content { padding: 22px 18px; }
            .sitara-topbar { padding: 0 18px; }
        }

        @media(max-width: 600px) {
            .sitara-sidebar { width: 75px; padding: 20px 8px; }
            .sitara-brand { font-size: 17px; margin-left: 3px; }
            .sitara-sidebar a { font-size: 11px; padding: 10px 5px; }
            .sitara-menu-title { font-size: 9px; margin-left: 3px; }
            .sitara-stats { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<div class="sitara-layout">

    <aside class="sitara-sidebar">
        <div class="sitara-brand">Si<span>TARA</span></div>

        <div class="sitara-menu-title">Menu Utama</div>
        <a href="../index.php">Dashboard</a>
        <a href="barang.php">Data Barang</a>
        <a href="tambah_barang.php">Tambah Barang</a>
        <a href="transaksi.php">Transaksi Barang</a>
        <a href="riwayat_transaksi.php" class="active">Riwayat Transaksi</a>
        <a href="laporan.php">Laporan Inventaris</a>
    </aside>

    <main class="sitara-main">

        <header class="sitara-topbar">
            <strong>Riwayat Transaksi</strong>
            <div class="sitara-profile">ST</div>
        </header>

        <section class="sitara-content">

            <div class="sitara-heading">
                <div>
                    <h1>Riwayat Transaksi</h1>
                    <p>Daftar seluruh aktivitas barang masuk dan barang keluar.</p>
                </div>

                <a href="transaksi.php" class="sitara-button">
                    + Tambah Transaksi
                </a>
            </div>

            <div class="sitara-stats">

                <div class="sitara-stat">
                    <p>Total Transaksi</p>
                    <h2><?= $totalTransaksi; ?></h2>
                </div>

                <div class="sitara-stat">
                    <p>Barang Masuk</p>
                    <h2><?= $totalMasuk; ?></h2>
                </div>

                <div class="sitara-stat">
                    <p>Barang Keluar</p>
                    <h2><?= $totalKeluar; ?></h2>
                </div>

            </div>

            <div class="sitara-panel">

                <h3>Daftar Aktivitas Transaksi</h3>

                <div class="sitara-table-wrap">
                    <table class="sitara-table">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Jenis Transaksi</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($daftarTransaksi)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($daftarTransaksi as $transaksi): ?>

                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td><?= htmlspecialchars($transaksi['kode_barang']); ?></td>
                                        <td><?= htmlspecialchars($transaksi['nama_barang']); ?></td>

                                        <td>
                                            <?php if ($transaksi['jenis'] === 'masuk'): ?>
                                                <span class="sitara-badge badge-masuk">Barang Masuk</span>
                                            <?php else: ?>
                                                <span class="sitara-badge badge-keluar">Barang Keluar</span>
                                            <?php endif; ?>
                                        </td>

                                        <td><?= (int) $transaksi['jumlah']; ?></td>

                                        <td><?= htmlspecialchars($transaksi['keterangan'] ?? '-'); ?></td>

                                        <td><?= htmlspecialchars($transaksi['tanggal_transaksi']); ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="sitara-empty">
                                        Belum ada riwayat transaksi.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>
