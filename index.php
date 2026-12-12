
<?php
require_once 'classes/Inventaris.php';

$inventaris = new Inventaris();

$totalBarang = $inventaris->getJumlahBarang();
$daftarBarang = $inventaris->getSemuaBarang();
$stokMenipis = $inventaris->getBarangStokMenipis();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard - SiTARA</title>
    <link rel="stylesheet" href="assets/css/style.css">

    <style>
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 30px;
            border-bottom: 1px solid #ffffff20;
            margin-bottom: 25px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: #2563EB;
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .brand h3 {
            color: #FFFFFF !important;
            font-size: 20px;
            font-weight: 800;
            margin: 0;
        }

        .brand h3 span {
            color: #70A5FF !important;
        }

        .brand small {
            color: #B9CBE5;
            font-size: 10px;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #102A56;
            color: white;
            padding: 25px 18px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 100;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .nav-menu a {
            color: #DCE7F5;
            padding: 12px 14px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background: #2563EB;
            color: white;
        }

        .sidebar-bottom {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
            border-top: 1px solid #ffffff20;
            padding-top: 20px;
            color: #B9CBE5;
            font-size: 12px;
        }

        .main-area {
            margin-left: 250px;
            width: calc(100% - 250px);
        }

        .topbar {
            height: 75px;
            background: white;
            border-bottom: 1px solid #E5EAF2;
            padding: 0 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .search-box {
            background: #F4F7FC;
            border: 1px solid #E5EAF2;
            border-radius: 9px;
            padding: 10px 15px;
            width: 320px;
            color: #64748B;
            font-size: 13px;
        }

        .profile {
            background: #EFF6FF;
            color: #155EEF;
            border-radius: 50%;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .content {
            padding: 32px 35px;
        }

        .page-heading {
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            margin-bottom: 5px;
        }

        .page-heading p {
            margin: 0;
            font-size: 13px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border: 1px solid #E5EAF2;
            border-radius: 13px;
            box-shadow: 0 4px 18px rgba(20,45,85,.05);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            background: #EFF6FF;
            color: #155EEF;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .stat-label {
            color: #64748B;
            font-size: 13px;
            font-weight: 500;
        }

        .stat-number {
            color: #172B4D;
            font-size: 30px;
            font-weight: 700;
            margin-top: 5px;
        }

        .table-panel {
            background: white;
            border: 1px solid #E5EAF2;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 4px 18px rgba(20,45,85,.05);
        }

        .table-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 12px;
        }

        .table-heading h2 {
            font-size: 17px;
            margin: 0;
        }

        .stock-warning {
            color: #DC4545;
            background: #FEF2F2;
            border-radius: 5px;
            padding: 4px 7px;
            font-size: 11px;
            font-weight: 600;
        }

        .stock-good {
            color: #16845A;
            background: #E8F8F0;
            border-radius: 5px;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 600;
        }

        .action-link {
            font-size: 12px;
            font-weight: 600;
            margin-right: 8px;
        }

        .action-edit {
            color: #155EEF;
        }

        .action-delete {
            color: #DC4545;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 20px 10px;
            }

            .brand {
                justify-content: center;
                padding: 5px 0 20px;
            }

            .brand-text,
            .nav-label,
            .sidebar-bottom {
                display: none;
            }

            .nav-menu a {
                justify-content: center;
                padding: 13px 5px;
                font-size: 19px;
            }

            .main-area {
                margin-left: 75px;
                width: calc(100% - 75px);
            }

            .topbar {
                padding: 0 15px;
            }

            .search-box {
                width: 180px;
            }

            .content {
                padding: 20px 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-panel {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="app-layout">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">▣</div>

            <div class="brand-text">
                <h3>Si<span>TARA</span></h3>
                <small>Sistem Informasi Tata Barang</small>
            </div>
        </div>

        <nav class="nav-menu">

            <a href="index.php" class="active">
                <span>⌂</span>
                <span class="nav-label">Dashboard</span>
            </a>

            <a href="pages/barang.php">
                <span>▤</span>
                <span class="nav-label">Data Barang</span>
            </a>

            <a href="pages/tambah_barang.php">
                <span>＋</span>
                <span class="nav-label">Tambah Barang</span>
            </a>

            <a href="pages/transaksi.php">
                <span>⇄</span>
                <span class="nav-label">Transaksi Barang</span>
            </a>

            <a href="pages/riwayat_transaksi.php">
                <span>◷</span>
                <span class="nav-label">Riwayat Transaksi</span>
            </a>

            <a href="pages/laporan.php">
                <span>▥</span>
                <span class="nav-label">Laporan Inventaris</span>
            </a>

        </nav>

        <div class="sidebar-bottom">
            SiTARA © 2026
            <br>Sistem Informasi Tata Barang
        </div>

    </aside>

    <div class="main-area">

        <header class="topbar">

            <div class="search-box">
                ⌕ &nbsp; Cari barang atau transaksi...
            </div>

            <div class="profile">ST</div>

        </header>

        <main class="content">

            <div class="page-heading">
                <h1>Dashboard</h1>
                <p>Selamat datang di sistem SiTARA.</p>
            </div>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon">▣</div>
                    <div class="stat-label">Total Jenis Barang</div>
                    <div class="stat-number">
                        <?= $totalBarang; ?>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">⚠</div>
                    <div class="stat-label">Barang dengan Stok Menipis</div>
                    <div class="stat-number">
                        <?= count($stokMenipis); ?>
                    </div>
                </div>

            </div>

            <section class="table-panel">

                <div class="table-heading">
                    <div>
                        <h2>Daftar Barang</h2>
                        <small>Informasi inventaris barang terbaru</small>
                    </div>

                    <a href="pages/barang.php" class="btn btn-primary btn-sm">
                        Lihat Semua
                    </a>
                </div>

                <div class="table-responsive">

                    <table class="table">

                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Kondisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (count($daftarBarang) > 0): ?>

                                <?php foreach ($daftarBarang as $index => $barang): ?>

                                    <tr>
                                        <td><?= $index + 1; ?></td>

                                        <td>
                                            <?= htmlspecialchars($barang['kode_barang']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['nama_barang']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['kategori']); ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['stok']); ?>

                                            <?php if ($barang['stok'] <= $barang['stok_minimum']): ?>
                                                <span class="stock-warning">Menipis</span>
                                            <?php else: ?>
                                                <span class="stock-good">Tersedia</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($barang['kondisi']); ?>
                                        </td>

                                        <td>
                                            <a class="action-link action-edit"
                                               href="pages/edit_barang.php?id=<?= $barang['id']; ?>">
                                                Edit
                                            </a>

                                            <a class="action-link action-delete"
                                               href="pages/hapus_barang.php?id=<?= $barang['id']; ?>">
                                                Hapus
                                            </a>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada data barang.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </section>

        </main>

    </div>

</div>

</body>
</html>
