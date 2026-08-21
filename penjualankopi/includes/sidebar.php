<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-2 d-md-block sidebar p-0">
            <div class="position-sticky">
                <div class="p-3 text-white text-center" style="background: #1a252f;">
                    <h5><i class="fas fa-coffee"></i> Sistem Kopi</h5>
                    <small>Selamat datang, <?= $_SESSION['nama_lengkap'] ?></small>
                    <br><small class="badge bg-info"><?= ucfirst($_SESSION['role']) ?></small>
                </div>
                <ul class="nav flex-column p-3">
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'users' ? 'active' : '' ?>" href="users.php">
                            <i class="fas fa-users"></i> Kelola User
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if(in_array($_SESSION['role'], ['admin', 'petugas'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'kopi' ? 'active' : '' ?>" href="kopi.php">
                            <i class="fas fa-coffee"></i> Data Kopi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'pemasok' ? 'active' : '' ?>" href="pemasok.php">
                            <i class="fas fa-truck"></i> Data Pemasok
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'pembeli' ? 'active' : '' ?>" href="pembeli.php">
                            <i class="fas fa-user-friends"></i> Data Pembeli
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'transaksi' ? 'active' : '' ?>" href="transaksi.php">
                            <i class="fas fa-shopping-cart"></i> Transaksi
                        </a>
                    </li>
                    
                    <?php if($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $active_page == 'laporan' ? 'active' : '' ?>" href="laporan.php">
                            <i class="fas fa-file-alt"></i> Laporan
                        </a>
                    </li>
                    <?php endif; ?>
                    
                    <li class="nav-item mt-3">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="col-md-10 ms-sm-auto px-md-4 py-4">