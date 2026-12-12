
<?php
require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();
$daftarBarang = $inventaris->getSemuaBarang();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - SiTARA</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .app-layout { display:flex; min-height:100vh; }

        .sidebar {
            width:250px;
            background:#102A56;
            color:white;
            padding:25px 18px;
            position:fixed;
            inset:0 auto 0 0;
            z-index:100;
        }

        .brand {
            display:flex;
            align-items:center;
            gap:12px;
            padding:5px 8px 30px;
            border-bottom:1px solid #ffffff20;
            margin-bottom:25px;
        }

        .brand-icon {
            width:40px;
            height:40px;
            background:#2563EB;
            border-radius:12px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:21px;
            color:white;
        }

        .brand h3 {
            color:#FFFFFF !important;
            font-size:20px;
            font-weight:800;
            margin:0;
        }

        .brand h3 span {
            color:#70A5FF !important;
        }

        .brand small {
            color:#B9CBE5;
            font-size:10px;
        }

        .nav-menu {
            display:flex;
            flex-direction:column;
            gap:8px;
        }

        .nav-menu a {
            color:#DCE7F5;
            padding:12px 14px;
            border-radius:9px;
            display:flex;
            align-items:center;
            gap:12px;
            font-size:13px;
            font-weight:500;
            text-decoration:none;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            background:#2563EB;
            color:white;
        }

        .sidebar-bottom {
            position:absolute;
            bottom:25px;
            left:18px;
            right:18px;
            border-top:1px solid #ffffff20;
            padding-top:20px;
            color:#B9CBE5;
            font-size:12px;
        }

        .main-area {
            margin-left:250px;
            width:calc(100% - 250px);
        }

        .topbar {
            height:75px;
            background:white;
            border-bottom:1px solid #E5EAF2;
            padding:0 35px;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        .search-box {
            background:#F4F7FC;
            border:1px solid #E5EAF2;
            border-radius:9px;
            padding:10px 15px;
            width:320px;
            color:#64748B;
            font-size:13px;
        }

        .profile {
            background:#EFF6FF;
            color:#155EEF;
            border-radius:50%;
            width:38px;
            height:38px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:700;
        }

        .content { padding:32px 35px; }

        .page-heading { margin-bottom:25px; }
        .page-heading h1 { font-size:25px; margin-bottom:5px; }
        .page-heading p { margin:0; font-size:13px; }

        .table-panel {
            background:white;
            border:1px solid #E5EAF2;
            border-radius:13px;
            padding:23px;
            box-shadow:0 4px 18px rgba(20,45,85,.05);
        }

        .table-heading {
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:20px;
            gap:12px;
        }

        .table-heading h2 { font-size:17px; margin:0; }

        .table {
            font-size:13px;
            vertical-align:middle;
        }

        .table thead th {
            background:#F1F5FA;
            color:#475569;
            font-weight:600;
            white-space:nowrap;
            padding:13px 12px;
            border-bottom:1px solid #E5EAF2;
        }

        .table tbody td {
            padding:12px;
            border-color:#E5EAF2;
        }

        .status {
            display:inline-block;
            padding:5px 9px;
            border-radius:20px;
            font-size:11px;
            font-weight:600;
        }

        .status-good { background:#E8F8F0; color:#16845A; }
        .status-low { background:#FFF4E5; color:#B76B08; }
        .status-damaged { background:#FEF2F2; color:#DC4545; }

        .action-btn {
            display:inline-block;
            padding:6px 10px;
            border-radius:6px;
            font-size:12px;
            font-weight:600;
            text-decoration:none;
            margin:2px;
        }

        .edit-btn { background:#EFF6FF; color:#155EEF; }
        .delete-btn { background:#FEF2F2; color:#DC4545; }

        @media(max-width:768px) {
            .sidebar { width:75px; padding:20px 10px; }
            .brand { justify-content:center; padding:5px 0 20px; }
            .brand-text,.nav-label,.sidebar-bottom { display:none; }
            .nav-menu a { justify-content:center; padding:13px 5px; font-size:19px; }
            .main-area { margin-left:75px; width:calc(100% - 75px); }
            .topbar { padding:0 15px; }
            .search-box { width:180px; }
            .content { padding:20px 15px; }
            .table-panel { padding:15px; }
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
            <a href="../index.php">
                <span>⌂</span><span class="nav-label">Dashboard</span>
            </a>

            <a href="barang.php" class="active">
                <span>▤</span><span class="nav-label">Data Barang</span>
            </a>

            <a href="tambah_barang.php">
                <span>＋</span><span class="nav-label">Tambah Barang</span>
            </a>

            <a href="transaksi.php">
                <span>⇄</span><span class="nav-label">Transaksi Barang</span>
            </a>

            <a href="riwayat_transaksi.php">
                <span>◷</span><span class="nav-label">Riwayat Transaksi</span>
            </a>

            <a href="laporan.php">
                <span>▥</span><span class="nav-label">Laporan Inventaris</span>
            </a>
        </nav>

        <div class="sidebar-bottom">
            SiTARA © 2026
            <br>Sistem Informasi Tata Barang
        </div>
    </aside>

    <div class="main-area">

        <header class="topbar">
            <div class="search-box">⌕ &nbsp; Cari barang atau transaksi...</div>
            <div class="profile">ST</div>
        </header>

        <main class="content">

            <div class="page-heading">
                <h1>Data Barang</h1>
                <p>Kelola dan pantau seluruh inventaris barang.</p>
            </div>

            <section class="table-panel">

                <div class="table-heading">
                    <div>
                        <h2>Daftar Inventaris</h2>
                        <small class="text-muted">
                            Total <?= count($daftarBarang); ?> jenis barang terdaftar
                        </small>
                    </div>

                    <a href="tambah_barang.php" class="btn btn-primary btn-sm">
                        + Tambah Barang
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Stok Minimum</th>
                                <th>Kondisi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php if (!empty($daftarBarang)): ?>
                            <?php $no = 1; ?>

                            <?php foreach ($daftarBarang as $barang): ?>
                                <tr>
                                    <td><?= $no++; ?></td>

                                    <td>
                                        <?= htmlspecialchars($barang['kode_barang']); ?>
                                    </td>

                                    <td>
                                        <strong><?= htmlspecialchars($barang['nama_barang']); ?></strong>
                                    </td>

                                    <td><?= htmlspecialchars($barang['kategori']); ?></td>

                                    <td><?= htmlspecialchars($barang['stok']); ?></td>

                                    <td><?= htmlspecialchars($barang['stok_minimum']); ?></td>

                                    <td>
                                        <?php if ($barang['kondisi'] === 'Baik'): ?>
                                            <span class="status status-good">Baik</span>
                                        <?php elseif ($barang['kondisi'] === 'Rusak Ringan'): ?>
                                            <span class="status status-low">Rusak Ringan</span>
                                        <?php else: ?>
                                            <span class="status status-damaged">
                                                <?= htmlspecialchars($barang['kondisi']); ?>
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($barang['stok'] <= $barang['stok_minimum']): ?>
                                            <br>
                                            <span class="status status-low">Stok Menipis</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a class="action-btn edit-btn"
                                           href="edit_barang.php?id=<?= $barang['id']; ?>">
                                            Edit
                                        </a>

                                        <a class="action-btn delete-btn"
                                           href="hapus_barang.php?id=<?= $barang['id']; ?>">
                                            Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">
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
