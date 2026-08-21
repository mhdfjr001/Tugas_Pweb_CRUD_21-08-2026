<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('transaksi');

$page_title = 'Transaksi';
$active_page = 'transaksi';

$message = '';
$error = '';

// Proses transaksi baru
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    try {
        $pdo->beginTransaction();
        
        $id_pembeli = $_POST['Id_Pembeli'];
        $tanggal = $_POST['Tanggal_Pembelian'];
        $metode = $_POST['Metode_Pembayaran'];
        $diskon = $_POST['Diskon'] ?? 0;
        
        // Hitung total
        $total = 0;
        $items = [];
        foreach($_POST['items'] as $item) {
            if(!empty($item['id_kopi']) && !empty($item['jumlah'])) {
                $stmt = $pdo->prepare("SELECT * FROM kopi WHERE Id_Kopi = ?");
                $stmt->execute([$item['id_kopi']]);
                $kopi = $stmt->fetch();
                
                if($kopi && $kopi['Stok'] >= $item['jumlah']) {
                    $subtotal = $kopi['Harga'] * $item['jumlah'];
                    $total += $subtotal;
                    $items[] = [
                        'id_kopi' => $kopi['Id_Kopi'],
                        'id_pemasok' => $item['id_pemasok'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $kopi['Harga'],
                        'subtotal' => $subtotal
                    ];
                } else {
                    throw new Exception('Stok tidak mencukupi untuk ' . $kopi['Nama_Kopi']);
                }
            }
        }
        
        if(empty($items)) {
            throw new Exception('Tidak ada item yang valid');
        }
        
        // Hitung total setelah diskon
        $total_pembayaran = $total - ($total * $diskon / 100);
        
        // Insert ke pembelian
        $stmt = $pdo->prepare("INSERT INTO pembelian (Id_Pembeli, Tanggal_Pembelian, Diskon, Total_Pembayaran, Metode_Pembayaran, Status_Pembayaran, created_by) VALUES (?, ?, ?, ?, ?, 'pending', ?)");
        $stmt->execute([$id_pembeli, $tanggal, $diskon, $total_pembayaran, $metode, $_SESSION['user_id']]);
        
        // Insert ke transaksi
        foreach($items as $item) {
            $stmt = $pdo->prepare("INSERT INTO transaksi (Id_Pembeli, Id_Kopi, Id_Pemasok, Jumlah_Barang, Harga_Satuan, Total_Harga) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$id_pembeli, $item['id_kopi'], $item['id_pemasok'], $item['jumlah'], $item['harga_satuan'], $item['subtotal']]);
        }
        
        $pdo->commit();
        $message = 'Transaksi berhasil disimpan!';
        logActivity('TAMBAH_TRANSAKSI', "Menambahkan transaksi: $id_pembeli");
        
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = 'Gagal menyimpan transaksi: ' . $e->getMessage();
    }
}

// Update status pembayaran
if(isset($_GET['action']) && $_GET['action'] == 'lunas' && isset($_GET['id'])) {
    try {
        $stmt = $pdo->prepare("UPDATE pembelian SET Status_Pembayaran = 'lunas', updated_at = NOW() WHERE Id_Pembeli = ?");
        $stmt->execute([$_GET['id']]);
        $message = 'Status pembayaran berhasil diupdate!';
        logActivity('UPDATE_PEMBAYARAN', "Mengupdate pembayaran: {$_GET['id']}");
    } catch(PDOException $e) {
        $error = 'Gagal mengupdate status: ' . $e->getMessage();
    }
}

// Ambil data untuk dropdown
$kopi_list = $pdo->query("SELECT * FROM kopi WHERE Stok > 0 ORDER BY Nama_Kopi")->fetchAll();
$pemasok_list = $pdo->query("SELECT * FROM pemasok ORDER BY Nama_Pemasok")->fetchAll();
$pembeli_list = $pdo->query("SELECT * FROM pembeli ORDER BY Nama_Pembeli")->fetchAll();

// Ambil data transaksi
$transaksi = $pdo->query("SELECT * FROM v_laporan_penjualan ORDER BY Tanggal_Pembelian DESC")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-shopping-cart"></i> Transaksi</h3>
    <hr>
    
    <?php if($message): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?= $message ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i> <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="fas fa-plus"></i> Transaksi Baru
    </button>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tanggal</th>
                    <th>ID Pembeli</th>
                    <th>Nama Kopi</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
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
                    <td>
                        <?php if($row['Status_Pembayaran'] == 'pending'): ?>
                        <a href="?action=lunas&id=<?= $row['Id_Pembeli'] ?>" class="btn btn-sm btn-success" onclick="return confirm('Konfirmasi pembayaran?')">
                            <i class="fas fa-check"></i> Bayar
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($transaksi)): ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada transaksi</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Transaksi -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transaksi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formTransaksi">
                <div class="modal-body">
                    <input type="hidden" name="action" value="tambah">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>ID Pembeli</label>
                                <select name="Id_Pembeli" class="form-control" required>
                                    <option value="">Pilih Pembeli</option>
                                    <?php foreach($pembeli_list as $p): ?>
                                    <option value="<?= $p['Id_Pembeli'] ?>"><?= htmlspecialchars($p['Id_Pembeli']) ?> - <?= htmlspecialchars($p['Nama_Pembeli']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tanggal</label>
                                <input type="date" name="Tanggal_Pembelian" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Metode Pembayaran</label>
                                <select name="Metode_Pembayaran" class="form-control" required>
                                    <option value="Tunai">Tunai</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="Kartu Kredit">Kartu Kredit</option>
                                    <option value="E-Wallet">E-Wallet</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Diskon (%)</label>
                                <input type="number" name="Diskon" class="form-control" value="0" step="0.01" min="0" max="100">
                            </div>
                        </div>
                    </div>
                    
                    <h5 class="mt-3">Detail Item</h5>
                    <div id="itemsContainer">
                        <div class="row item-row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label>Kopi</label>
                                    <select name="items[0][id_kopi]" class="form-control" required>
                                        <option value="">Pilih Kopi</option>
                                        <?php foreach($kopi_list as $k): ?>
                                        <option value="<?= $k['Id_Kopi'] ?>"><?= htmlspecialchars($k['Nama_Kopi']) ?> (Stok: <?= $k['Stok'] ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label>Pemasok</label>
                                    <select name="items[0][id_pemasok]" class="form-control" required>
                                        <option value="">Pilih Pemasok</option>
                                        <?php foreach($pemasok_list as $p): ?>
                                        <option value="<?= $p['Id_Pemasok'] ?>"><?= htmlspecialchars($p['Nama_Pemasok']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label>Jumlah</label>
                                    <input type="number" name="items[0][jumlah]" class="form-control" min="1" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="mb-3">
                                    <label>&nbsp;</label>
                                    <button type="button" class="btn btn-danger form-control" onclick="removeItem(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" class="btn btn-sm btn-success" onclick="addItem()">
                        <i class="fas fa-plus"></i> Tambah Item
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let itemCount = 1;

function addItem() {
    const container = document.getElementById('itemsContainer');
    const newRow = document.createElement('div');
    newRow.className = 'row item-row mt-2';
    newRow.innerHTML = `
        <div class="col-md-4">
            <div class="mb-3">
                <label>Kopi</label>
                <select name="items[${itemCount}][id_kopi]" class="form-control" required>
                    <option value="">Pilih Kopi</option>
                    <?php foreach($kopi_list as $k): ?>
                    <option value="<?= $k['Id_Kopi'] ?>"><?= htmlspecialchars($k['Nama_Kopi']) ?> (Stok: <?= $k['Stok'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label>Pemasok</label>
                <select name="items[${itemCount}][id_pemasok]" class="form-control" required>
                    <option value="">Pilih Pemasok</option>
                    <?php foreach($pemasok_list as $p): ?>
                    <option value="<?= $p['Id_Pemasok'] ?>"><?= htmlspecialchars($p['Nama_Pemasok']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-3">
            <div class="mb-3">
                <label>Jumlah</label>
                <input type="number" name="items[${itemCount}][jumlah]" class="form-control" min="1" required>
            </div>
        </div>
        <div class="col-md-2">
            <div class="mb-3">
                <label>&nbsp;</label>
                <button type="button" class="btn btn-danger form-control" onclick="removeItem(this)">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newRow);
    itemCount++;
}

function removeItem(btn) {
    const row = btn.closest('.item-row');
    if(document.querySelectorAll('.item-row').length > 1) {
        row.remove();
    } else {
        alert('Minimal 1 item!');
    }
}
</script>

<?php include '../includes/footer.php'; ?>