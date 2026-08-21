<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('laporan');

$page_title = 'Laporan';
$active_page = 'laporan';

// Filter laporan
$filter_bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$filter_tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Laporan penjualan per bulan
$laporan = $pdo->prepare("SELECT * FROM v_laporan_penjualan WHERE MONTH(Tanggal_Pembelian) = ? AND YEAR(Tanggal_Pembelian) = ? ORDER BY Tanggal_Pembelian DESC");
$laporan->execute([$filter_bulan, $filter_tahun]);
$data_laporan = $laporan->fetchAll();

// Total pendapatan
$total = $pdo->prepare("SELECT SUM(Total_Pembayaran) as total FROM pembelian WHERE MONTH(Tanggal_Pembelian) = ? AND YEAR(Tanggal_Pembelian) = ? AND Status_Pembayaran = 'lunas'");
$total->execute([$filter_bulan, $filter_tahun]);
$total_pendapatan = $total->fetch()['total'] ?? 0;

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-file-alt"></i> Laporan Penjualan</h3>
    <hr>
    
    <!-- Filter -->
    <form method="GET" class="row mb-4">
        <div class="col-md-3">
            <label>Bulan</label>
            <select name="bulan" class="form-control">
                <?php for($m=1; $m<=12; $m++): ?>
                <option value="<?= str_pad($m, 2, '0', STR_PAD_LEFT) ?>" <?= $filter_bulan == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : '' ?>>
                    <?= date('F', mktime(0,0,0,$m,1)) ?>
                </option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Tahun</label>
            <select name="tahun" class="form-control">
                <?php for($y=date('Y'); $y>=date('Y')-5; $y--): ?>
                <option value="<?= $y ?>" <?= $filter_tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label>
            <button type="submit" class="btn btn-primary form-control">
                <i class="fas fa-filter"></i> Filter
            </button>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label>
            <button onclick="window.print()" class="btn btn-success form-control">
                <i class="fas fa-print"></i> Cetak
            </button>
        </div>
    </form>
    
    <!-- Summary -->
    <div class="card bg-success text-white mb-4">
        <div class="card-body">
            <h5>Total Pendapatan Bulan <?= date('F', mktime(0,0,0,$filter_bulan,1)) ?> <?= $filter_tahun ?></h5>
            <h3>Rp <?= number_format($total_pendapatan, 0, ',', '.') ?></h3>
        </div>
    </div>
    
    <!-- Tabel Laporan -->
    <div class="table-responsive">
        <table class="table table-striped table-hover" id="laporanTable">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>ID Pembeli</th>
                    <th>Nama Kopi</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($data_laporan as $row): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($row['Tanggal_Pembelian'])) ?></td>
                    <td><?= htmlspecialchars($row['Id_Pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['Nama_Kopi']) ?></td>
                    <td><?= $row['Jumlah_Barang'] ?></td>
                    <td>Rp <?= number_format($row['Harga_Satuan'], 0, ',', '.') ?></td>
                    <td>Rp <?= number_format($row['Total_Harga'], 0, ',', '.') ?></td>
                    <td>
                        <span class="badge bg-<?= $row['Status_Pembayaran'] == 'lunas' ? 'success' : 'warning' ?>">
                            <?= ucfirst($row['Status_Pembayaran']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($data_laporan)): ?>
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data untuk periode ini</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>