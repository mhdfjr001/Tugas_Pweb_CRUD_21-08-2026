<?php
require_once '../config/database.php';
require_once '../includes/auth.php';
checkAccess('pembeli');

$page_title = 'Data Pembeli';
$active_page = 'pembeli';

$pembeli = $pdo->query("SELECT * FROM pembeli ORDER BY Id_Pembeli")->fetchAll();

include '../includes/header.php';
include '../includes/sidebar.php';
?>

<div class="fade-in">
    <h3><i class="fas fa-user-friends"></i> Data Pembeli</h3>
    <hr>
    
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Jenis Kelamin</th>
                    <th>Level</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pembeli as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Id_Pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['Nama_Pembeli']) ?></td>
                    <td><?= htmlspecialchars($row['Alamat']) ?></td>
                    <td><?= htmlspecialchars($row['Telepon']) ?></td>
                    <td><?= htmlspecialchars($row['Email']) ?></td>
                    <td><?= $row['Jenis_Kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                    <td>
                        <span class="badge bg-<?= $row['Level'] == 'gold' ? 'warning' : ($row['Level'] == 'platinum' ? 'info' : 'secondary') ?>">
                            <?= ucfirst($row['Level']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($pembeli)): ?>
                <tr>
                    <td colspan="7" class="text-center">Belum ada data pembeli</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>