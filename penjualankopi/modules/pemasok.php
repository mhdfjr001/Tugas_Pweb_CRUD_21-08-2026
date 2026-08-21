<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('pemasok');

$page_title = 'Data Pemasok';
$active_page = 'pemasok';

$message = '';
$error = '';

// Proses CRUD
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        switch($_POST['action']) {
            case 'tambah':
                $id = $_POST['Id_Pemasok'];
                $nama = $_POST['Nama_Pemasok'];
                $alamat = $_POST['Alamat'];
                $kota = $_POST['Kota'];
                $provinsi = $_POST['Provinsi'];
                $telepon = $_POST['Telepon'];
                $email = $_POST['Email'];
                $kontak = $_POST['Kontak_Person'];
                
                $stmt = $pdo->prepare("INSERT INTO pemasok (Id_Pemasok, Nama_Pemasok, Alamat, Kota, Provinsi, Telepon, Email, Kontak_Person) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id, $nama, $alamat, $kota, $provinsi, $telepon, $email, $kontak]);
                $message = 'Data pemasok berhasil ditambahkan!';
                logActivity('TAMBAH_PEMASOK', "Menambahkan pemasok: $nama");
                break;
                
            case 'edit':
                $id = $_POST['Id_Pemasok'];
                $nama = $_POST['Nama_Pemasok'];
                $alamat = $_POST['Alamat'];
                $kota = $_POST['Kota'];
                $provinsi = $_POST['Provinsi'];
                $telepon = $_POST['Telepon'];
                $email = $_POST['Email'];
                $kontak = $_POST['Kontak_Person'];
                
                $stmt = $pdo->prepare("UPDATE pemasok SET Nama_Pemasok=?, Alamat=?, Kota=?, Provinsi=?, Telepon=?, Email=?, Kontak_Person=? WHERE Id_Pemasok=?");
                $stmt->execute([$nama, $alamat, $kota, $provinsi, $telepon, $email, $kontak, $id]);
                $message = 'Data pemasok berhasil diupdate!';
                logActivity('EDIT_PEMASOK', "Mengupdate pemasok: $nama");
                break;
                
            case 'hapus':
                $id = $_POST['Id_Pemasok'];
                $stmt = $pdo->prepare("DELETE FROM pemasok WHERE Id_Pemasok=?");
                $stmt->execute([$id]);
                $message = 'Data pemasok berhasil dihapus!';
                logActivity('HAPUS_PEMASOK', "Menghapus pemasok ID: $id");
                break;
        }
    } catch(PDOException $e) {
        $error = 'Gagal: ' . $e->getMessage();
    }
}

$pemasok = $pdo->query("SELECT * FROM pemasok ORDER BY Id_Pemasok")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-truck"></i> Data Pemasok</h3>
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
        <i class="fas fa-plus"></i> Tambah Pemasok
    </button>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama Pemasok</th>
                    <th>Alamat</th>
                    <th>Kota</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pemasok as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Id_Pemasok']) ?></td>
                    <td><?= htmlspecialchars($row['Nama_Pemasok']) ?></td>
                    <td><?= htmlspecialchars($row['Alamat']) ?></td>
                    <td><?= htmlspecialchars($row['Kota']) ?></td>
                    <td><?= htmlspecialchars($row['Telepon']) ?></td>
                    <td><?= htmlspecialchars($row['Email']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['Id_Pemasok'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row['Id_Pemasok'] ?>">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
                
                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['Id_Pemasok'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Pemasok</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="Id_Pemasok" value="<?= $row['Id_Pemasok'] ?>">
                                    
                                    <div class="mb-3">
                                        <label>Nama Pemasok</label>
                                        <input type="text" name="Nama_Pemasok" class="form-control" value="<?= htmlspecialchars($row['Nama_Pemasok']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Alamat</label>
                                        <input type="text" name="Alamat" class="form-control" value="<?= htmlspecialchars($row['Alamat']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Kota</label>
                                        <input type="text" name="Kota" class="form-control" value="<?= htmlspecialchars($row['Kota']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Provinsi</label>
                                        <input type="text" name="Provinsi" class="form-control" value="<?= htmlspecialchars($row['Provinsi']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Telepon</label>
                                        <input type="text" name="Telepon" class="form-control" value="<?= htmlspecialchars($row['Telepon']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Email</label>
                                        <input type="email" name="Email" class="form-control" value="<?= htmlspecialchars($row['Email']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Kontak Person</label>
                                        <input type="text" name="Kontak_Person" class="form-control" value="<?= htmlspecialchars($row['Kontak_Person']) ?>">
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
                <div class="modal fade" id="modalHapus<?= $row['Id_Pemasok'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus Pemasok</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="Id_Pemasok" value="<?= $row['Id_Pemasok'] ?>">
                                    <p>Yakin ingin menghapus <strong><?= htmlspecialchars($row['Nama_Pemasok']) ?></strong>?</p>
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
                <h5 class="modal-title">Tambah Pemasok</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="tambah">
                    
                    <div class="mb-3">
                        <label>ID Pemasok</label>
                        <input type="text" name="Id_Pemasok" class="form-control" placeholder="Contoh: PK-003" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Pemasok</label>
                        <input type="text" name="Nama_Pemasok" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Alamat</label>
                        <input type="text" name="Alamat" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Kota</label>
                        <input type="text" name="Kota" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Provinsi</label>
                        <input type="text" name="Provinsi" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Telepon</label>
                        <input type="text" name="Telepon" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="Email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Kontak Person</label>
                        <input type="text" name="Kontak_Person" class="form-control">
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