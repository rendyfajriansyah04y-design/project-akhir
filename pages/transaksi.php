
<?php
require_once '../classes/Inventaris.php';

$inventaris = new Inventaris();
$daftarBarang = $inventaris->getSemuaBarang();

$pesan = '';
$jenisPesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $barangId = (int) ($_POST['barang_id'] ?? 0);
    $jenis = $_POST['jenis'] ?? '';
    $jumlah = (int) ($_POST['jumlah'] ?? 0);
    $keterangan = trim($_POST['keterangan'] ?? '');

    try {
        if ($barangId <= 0) {
            throw new Exception("Silakan pilih barang.");
        }

        if (!in_array($jenis, ['masuk', 'keluar'], true)) {
            throw new Exception("Jenis transaksi tidak valid.");
        }

        if ($jumlah <= 0) {
            throw new Exception("Jumlah harus lebih dari 0.");
        }

        $inventaris->tambahTransaksi(
            $barangId,
            $jenis,
            $jumlah,
            $keterangan
        );

        $pesan = "Transaksi berhasil! Stok barang telah diperbarui.";
        $jenisPesan = 'success';

        $daftarBarang = $inventaris->getSemuaBarang();

    } catch (Exception $e) {
        $pesan = $e->getMessage();
        $jenisPesan = 'danger';

        $daftarBarang = $inventaris->getSemuaBarang();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/css/style.css">

    <title>Transaksi Barang - SiTARA</title>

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

        .brand span {
            color: #70A5FF;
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

        .layout {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(250px, 1fr);
            gap: 22px;
            align-items: start;
        }

        .card-custom {
            background: white;
            border: 1px solid #E5EAF2;
            border-radius: 14px;
            padding: 26px;
            box-shadow: 0 3px 12px rgba(16, 42, 86, 0.04);
            margin-bottom: 18px;
        }

        .card-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 7px;
        }

        .card-description {
            font-size: 12px;
            color: #64748B;
            margin: 0 0 25px;
        }

        .form-group {
            margin-bottom: 21px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
            color: #344563;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #DCE3ED;
            border-radius: 8px;
            background: white;
            color: #172B4D;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        input,
        select {
            height: 44px;
        }

        textarea {
            resize: vertical;
            min-height: 95px;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #155EEF;
            box-shadow: 0 0 0 3px #155EEF18;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            padding-top: 20px;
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

        .info-box {
            padding: 17px;
            border-radius: 10px;
            margin-top: 15px;
            background: #EFF6FF;
            border: 1px solid #DBEAFE;
            color: #1E40AF;
        }

        .info-box h3 {
            font-size: 13px;
            margin: 0 0 7px;
        }

        .info-box p {
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        .info-box.outgoing {
            background: #FFF7ED;
            border-color: #FED7AA;
            color: #9A3412;
        }

        .alert {
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 22px;
            font-size: 12px;
        }

        .alert.success {
            background: #DCFCE7;
            color: #166534;
            border: 1px solid #BBF7D0;
        }

        .alert.danger {
            background: #FEE2E2;
            color: #991B1B;
            border: 1px solid #FECACA;
        }

        .stock-info {
            margin-top: 9px;
            font-size: 12px;
        }

        .text-success {
            color: #15803D;
        }

        @media (max-width: 900px) {
            .layout {
                grid-template-columns: 1fr;
            }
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

            .card-custom {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="brand">Si<span>TARA</span></div>
    <div class="brand-subtitle">Sistem Informasi Tata Barang</div>

    <div class="menu-label">MENU UTAMA</div>

    <a href="../index.php" class="nav-link">Dashboard</a>
    <a href="barang.php" class="nav-link">Data Barang</a>
    <a href="tambah_barang.php" class="nav-link">Tambah Barang</a>
    <a href="transaksi.php" class="nav-link active">Transaksi</a>
    <a href="riwayat_transaksi.php" class="nav-link">Riwayat Transaksi</a>
    <a href="laporan.php" class="nav-link">Laporan</a>

</aside>

<div class="main">

    <header class="topbar">
        <div class="topbar-title">Transaksi Barang</div>
        <div class="profile">ST</div>
    </header>

    <main class="content">

        <div class="breadcrumb">Dashboard / Transaksi Barang</div>

        <div class="page-heading">
            <h1>Transaksi Barang</h1>
            <p>Kelola aktivitas barang masuk dan barang keluar.</p>
        </div>

        <?php if ($pesan !== ''): ?>
            <div class="alert <?= htmlspecialchars($jenisPesan); ?>">
                <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <div class="layout">

            <section class="card-custom">

                <h2 class="card-title">Formulir Transaksi</h2>
                <p class="card-description">
                    Masukkan informasi transaksi barang dengan benar.
                </p>

                <form method="POST" id="formTransaksi">

                    <div class="form-group">
                        <label for="barang_id">Pilih Barang</label>

                        <select name="barang_id" id="barang_id" required>
                            <option value="">-- Pilih Barang --</option>

                            <?php foreach ($daftarBarang as $barang): ?>
                                <option
                                    value="<?= (int)$barang['id']; ?>"
                                    data-stok="<?= (int)$barang['stok']; ?>">

                                    <?= htmlspecialchars($barang['kode_barang']); ?>
                                    -
                                    <?= htmlspecialchars($barang['nama_barang']); ?>
                                    (Stok: <?= (int)$barang['stok']; ?>)

                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jenis">Jenis Transaksi</label>

                        <select name="jenis" id="jenis" required>
                            <option value="">-- Pilih Jenis Transaksi --</option>
                            <option value="masuk">Barang Masuk</option>
                            <option value="keluar">Barang Keluar</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="jumlah">Jumlah Barang</label>

                        <input
                            type="number"
                            name="jumlah"
                            id="jumlah"
                            min="1"
                            step="1"
                            required
                            placeholder="Masukkan jumlah barang">

                        <div id="infoStok" class="stock-info"></div>
                    </div>

                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>

                        <textarea
                            name="keterangan"
                            id="keterangan"
                            rows="3"
                            placeholder="Masukkan keterangan transaksi"></textarea>
                    </div>

                    <div class="form-actions">

                        <button type="submit" class="btn btn-primary">
                            Simpan Transaksi
                        </button>

                        <a href="riwayat_transaksi.php" class="btn btn-secondary">
                            Lihat Riwayat
                        </a>

                    </div>

                </form>

            </section>

            <aside>

                <section class="card-custom">
                    <h2 class="card-title">Informasi Transaksi</h2>
                    <p class="card-description">
                        Kenali jenis transaksi sebelum melakukan pencatatan.
                    </p>

                    <div class="info-box">
                        <h3>Barang Masuk</h3>
                        <p>
                            Menambahkan jumlah stok barang yang tersedia
                            ke dalam inventaris.
                        </p>
                    </div>

                    <div class="info-box outgoing">
                        <h3>Barang Keluar</h3>
                        <p>
                            Mengurangi stok barang sesuai jumlah
                            pengeluaran yang dilakukan.
                        </p>
                    </div>
                </section>

                <section class="card-custom">
                    <h2 class="card-title">Perhatian</h2>
                    <p class="card-description" style="margin-bottom:0; line-height:1.7;">
                        Pastikan jumlah barang sesuai dengan aktivitas
                        sebenarnya. Sistem akan menolak pengeluaran
                        apabila stok tidak mencukupi.
                    </p>
                </section>

            </aside>

        </div>

    </main>

</div>

<script>
const pilihanBarang = document.getElementById('barang_id');
const jenisTransaksi = document.getElementById('jenis');
const jumlahBarang = document.getElementById('jumlah');
const infoStok = document.getElementById('infoStok');
const formTransaksi = document.getElementById('formTransaksi');

let stokTersedia = 0;

function periksaStok() {
    const jumlah = Number(jumlahBarang.value);
    const jenis = jenisTransaksi.value;

    infoStok.innerHTML = '';
    jumlahBarang.setCustomValidity('');

    if (pilihanBarang.value !== '' && jenis === 'keluar') {
        if (jumlah > stokTersedia) {
            infoStok.innerHTML = `
                <div class="alert danger">
                    <strong>Stok melebihi batas!</strong><br>
                    Jumlah barang keluar tidak boleh melebihi
                    stok tersedia (${stokTersedia} barang).
                </div>
            `;

            jumlahBarang.setCustomValidity('Stok tidak mencukupi!');

        } else if (jumlah > 0) {
            infoStok.innerHTML = `
                <div class="text-success">
                    Stok tersedia: ${stokTersedia} barang.
                </div>
            `;
        }
    }
}

pilihanBarang.addEventListener('change', function() {
    const opsi = pilihanBarang.options[pilihanBarang.selectedIndex];

    stokTersedia = Number(opsi.getAttribute('data-stok')) || 0;

    jumlahBarang.value = '';
    periksaStok();
});

jenisTransaksi.addEventListener('change', periksaStok);
jumlahBarang.addEventListener('input', periksaStok);

formTransaksi.addEventListener('submit', function(event) {
    periksaStok();

    if (!formTransaksi.checkValidity()) {
        event.preventDefault();
        formTransaksi.reportValidity();
    }
});
</script>

</body>
</html>
