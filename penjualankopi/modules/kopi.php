<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('kopi');

$page_title = 'Data Kopi';
$active_page = 'kopi';

$message = '';
$error = '';

// Proses CRUD
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        switch($_POST['action']) {
            case 'tambah':
                $id = $_POST['Id_Kopi'];
                $nama = $_POST['Nama_Kopi'];
                $jenis = $_POST['Jenis_Kopi'];
                $harga = $_POST['Harga'];
                $stok = $_POST['Stok'];
                
                $stmt = $pdo->prepare("INSERT INTO kopi (Id_Kopi, Nama_Kopi, Jenis_Kopi, Harga, Stok, created_by) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id, $nama, $jenis, $harga, $stok, $_SESSION['user_id']]);
                $message = 'Data kopi berhasil ditambahkan!';
                logActivity('TAMBAH_KOPI', "Menambahkan kopi: $nama");
                break;
                
            case 'edit':
                $id = $_POST['Id_Kopi'];
                $nama = $_POST['Nama_Kopi'];
                $jenis = $_POST['Jenis_Kopi'];
                $harga = $_POST['Harga'];
                $stok = $_POST['Stok'];
                
                $stmt = $pdo->prepare("UPDATE kopi SET Nama_Kopi=?, Jenis_Kopi=?, Harga=?, Stok=? WHERE Id_Kopi=?");
                $stmt->execute([$nama, $jenis, $harga, $stok, $id]);
                $message = 'Data kopi berhasil diupdate!';
                logActivity('EDIT_KOPI', "Mengupdate kopi: $nama");
                break;
                
            case 'hapus':
                $id = $_POST['Id_Kopi'];
                $stmt = $pdo->prepare("DELETE FROM kopi WHERE Id_Kopi=?");
                $stmt->execute([$id]);
                $message = 'Data kopi berhasil dihapus!';
                logActivity('HAPUS_KOPI', "Menghapus kopi ID: $id");
                break;
        }
    } catch(PDOException $e) {
        $error = 'Gagal: ' . $e->getMessage();
    }
}

$kopi = $pdo->query("SELECT * FROM kopi ORDER BY Id_Kopi")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-coffee"></i> Data Kopi</h3>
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
        <i class="fas fa-plus"></i> Tambah Kopi
    </button>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Kopi</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($kopi as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Id_Kopi']) ?></td>
                    <td><?= htmlspecialchars($row['Nama_Kopi']) ?></td>
                    <td><?= htmlspecialchars($row['Jenis_Kopi']) ?></td>
                    <td>Rp <?= number_format($row['Harga'], 0, ',', '.') ?></td>
                    <td><?= $row['Stok'] ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['Id_Kopi'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row['Id_Kopi'] ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                
                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['Id_Kopi'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Kopi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="Id_Kopi" value="<?= $row['Id_Kopi'] ?>">
                                    
                                    <div class="mb-3">
                                        <label>Nama Kopi</label>
                                        <input type="text" name="Nama_Kopi" class="form-control" value="<?= htmlspecialchars($row['Nama_Kopi']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Jenis Kopi</label>
                                        <select name="Jenis_Kopi" class="form-control">
                                            <option value="Arabika" <?= $row['Jenis_Kopi'] == 'Arabika' ? 'selected' : '' ?>>Arabika</option>
                                            <option value="Robusta" <?= $row['Jenis_Kopi'] == 'Robusta' ? 'selected' : '' ?>>Robusta</option>
                                            <option value="Liberika" <?= $row['Jenis_Kopi'] == 'Liberika' ? 'selected' : '' ?>>Liberika</option>
                                            <option value="Excelsa" <?= $row['Jenis_Kopi'] == 'Excelsa' ? 'selected' : '' ?>>Excelsa</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Harga</label>
                                        <input type="number" name="Harga" class="form-control" value="<?= $row['Harga'] ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Stok</label>
                                        <input type="number" name="Stok" class="form-control" value="<?= $row['Stok'] ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Modal Hapus -->
                <div class="modal fade" id="modalHapus<?= $row['Id_Kopi'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Kopi</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="Id_Kopi" value="<?= $row['Id_Kopi'] ?>">
                                    <p>Yakin ingin menghapus <strong><?= htmlspecialchars($row['Nama_Kopi']) ?></strong>?</p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Kopi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="tambah">
                    
                    <div class="mb-3">
                        <label>ID Kopi</label>
                        <input type="text" name="Id_Kopi" class="form-control" placeholder="Contoh: K-05" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Kopi</label>
                        <input type="text" name="Nama_Kopi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Jenis Kopi</label>
                        <select name="Jenis_Kopi" class="form-control">
                            <option value="Arabika">Arabika</option>
                            <option value="Robusta">Robusta</option>
                            <option value="Liberika">Liberika</option>
                            <option value="Excelsa">Excelsa</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Harga</label>
                        <input type="number" name="Harga" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Stok</label>
                        <input type="number" name="Stok" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>