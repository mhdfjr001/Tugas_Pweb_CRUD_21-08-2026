<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('users');

$page_title = 'Kelola User';
$active_page = 'users';

$message = '';
$error = '';

// Proses CRUD
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        switch($_POST['action']) {
            case 'tambah':
                $username = trim($_POST['username']);
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $nama = trim($_POST['nama_lengkap']);
                $email = trim($_POST['email']);
                $role = $_POST['role'];
                
                $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, email, role) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$username, $password, $nama, $email, $role]);
                $message = 'User berhasil ditambahkan!';
                logActivity('TAMBAH_USER', "Menambahkan user: $username");
                break;
                
            case 'edit':
                $id = $_POST['id_user'];
                $username = trim($_POST['username']);
                $nama = trim($_POST['nama_lengkap']);
                $email = trim($_POST['email']);
                $role = $_POST['role'];
                $status = $_POST['status'];
                
                $sql = "UPDATE users SET username=?, nama_lengkap=?, email=?, role=?, status=? WHERE id_user=?";
                $params = [$username, $nama, $email, $role, $status, $id];
                
                if(!empty($_POST['password'])) {
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET username=?, password=?, nama_lengkap=?, email=?, role=?, status=? WHERE id_user=?";
                    $params = [$username, $password, $nama, $email, $role, $status, $id];
                }
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute($params);
                $message = 'User berhasil diupdate!';
                logActivity('EDIT_USER', "Mengupdate user: $username");
                break;
                
            case 'hapus':
                $id = $_POST['id_user'];
                if($id != 1) { // Tidak boleh hapus admin utama
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id_user=?");
                    $stmt->execute([$id]);
                    $message = 'User berhasil dihapus!';
                    logActivity('HAPUS_USER', "Menghapus user ID: $id");
                } else {
                    $error = 'Tidak dapat menghapus admin utama!';
                }
                break;
        }
    } catch(PDOException $e) {
        $error = 'Gagal: ' . $e->getMessage();
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY id_user")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-users"></i> Kelola User</h3>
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
        <i class="fas fa-plus"></i> Tambah User
    </button>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $row): ?>
                <tr>
                    <td><?= $row['id_user'] ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td>
                        <span class="badge bg-<?= $row['role'] == 'admin' ? 'danger' : ($row['role'] == 'petugas' ? 'warning' : 'info') ?>">
                            <?= ucfirst($row['role']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-<?= $row['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_user'] ?>">
                            <i class="fas fa-edit"></i>
                        </button>
                        <?php if($row['id_user'] != 1): ?>
                        <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row['id_user'] ?>" onclick="return confirm('Yakin hapus user ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                        <?php endif; ?>
                    </td>
                </tr>
                
                <!-- Modal Edit -->
                <div class="modal fade" id="modalEdit<?= $row['id_user'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Edit User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="edit">
                                    <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                                    
                                    <div class="mb-3">
                                        <label>Username</label>
                                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($row['username']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Password (kosongkan jika tidak diubah)</label>
                                        <input type="password" name="password" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label>Nama Lengkap</label>
                                        <input type="text" name="nama_lengkap" class="form-control" value="<?= htmlspecialchars($row['nama_lengkap']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label>Email</label>
                                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($row['email']) ?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Role</label>
                                        <select name="role" class="form-control">
                                            <option value="admin" <?= $row['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                            <option value="petugas" <?= $row['role'] == 'petugas' ? 'selected' : '' ?>>Petugas</option>
                                            <option value="pengguna" <?= $row['role'] == 'pengguna' ? 'selected' : '' ?>>Kasir</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="aktif" <?= $row['status'] == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                                            <option value="nonaktif" <?= $row['status'] == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                                        </select>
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
                <div class="modal fade" id="modalHapus<?= $row['id_user'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Hapus User</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <form method="POST">
                                <div class="modal-body">
                                    <input type="hidden" name="action" value="hapus">
                                    <input type="hidden" name="id_user" value="<?= $row['id_user'] ?>">
                                    <p>Yakin ingin menghapus user <strong><?= htmlspecialchars($row['username']) ?></strong>?</p>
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
                <h5 class="modal-title">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="tambah">
                    
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="admin">Admin</option>
                            <option value="petugas">Petugas</option>
                            <option value="pengguna">Kasir</option>
                        </select>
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