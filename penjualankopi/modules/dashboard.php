<?php
require_once '../config/database.php';
require_once '../includes/auth.php';

$page_title = 'Dashboard';
$active_page = 'dashboard';
$role = $_SESSION['role'];

// Ambil data dashboard
$summary = $pdo->query("SELECT * FROM v_dashboard_summary")->fetch();

// Transaksi terbaru
$transaksi = $pdo->query("SELECT * FROM v_laporan_penjualan LIMIT 10")->fetchAll();

// Transaksi berjalan
$berjalan = $pdo->query("SELECT * FROM v_transaksi_berjalan")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-tachometer-alt"></i> Dashboard</h3>
    <hr>
    
    <!-- Statistik -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card bg-purple">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Produk</h6>
                        <h3><?= number_format($summary['Total_Produk'] ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-coffee"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card bg-blue">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Total Pelanggan</h6>
                        <h3><?= number_format($summary['Total_Pelanggan'] ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card bg-green">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Transaksi Pending</h6>
                        <h3><?= number_format($summary['Transaksi_Pending'] ?? 0) ?></h3>
                    </div>
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card bg-orange">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6>Pendapatan Bulan Ini</h6>
                        <h3>Rp <?= number_format($summary['Pendapatan_Bulan_Ini'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transaksi Berjalan -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-warning">
                    <h5><i class="fas fa-spinner"></i> Transaksi Berjalan</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID Pembeli</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Metode</th>
                                    <th>Status</th>
                                    <th>Jumlah Item</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($berjalan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada transaksi berjalan</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach($berjalan as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['Id_Pembeli']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['Tanggal_Pembelian'])) ?></td>
                                    <td>Rp <?= number_format($row['Total_Pembayaran'], 0, ',', '.') ?></td>
                                    <td><?= htmlspecialchars($row['Metode_Pembayaran']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['Status_Pembayaran'] == 'pending' ? 'warning' : 'success' ?>">
                                            <?= ucfirst($row['Status_Pembayaran']) ?>
                                        </span>
                                    </td>
                                    <td><?= $row['Jumlah_Item'] ?></td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transaksi Terbaru -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5><i class="fas fa-history"></i> Transaksi Terbaru</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>ID Pembeli</th>
                                    <th>Nama Kopi</th>
                                    <th>Jumlah</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($transaksi)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada transaksi</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach($transaksi as $row): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($row['Tanggal_Pembelian'])) ?></td>
                                    <td><?= htmlspecialchars($row['Id_Pembeli']) ?></td>
                                    <td><?= htmlspecialchars($row['Nama_Kopi']) ?></td>
                                    <td><?= $row['Jumlah_Barang'] ?></td>
                                    <td>Rp <?= number_format($row['Total_Harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <span class="badge bg-<?= $row['Status_Pembayaran'] == 'lunas' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($row['Status_Pembayaran']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>