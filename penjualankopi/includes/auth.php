<?php
// Cek autentikasi
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Cek role untuk akses
function checkRole($roles = []) {
    if(!in_array($_SESSION['role'], $roles)) {
        header('Location: dashboard.php');
        exit();
    }
}

// Cek akses halaman
function checkAccess($page) {
    $role = $_SESSION['role'];
    $access = [
        'dashboard' => ['admin', 'petugas', 'pengguna'],
        'users' => ['admin'],
        'kopi' => ['admin', 'petugas'],
        'pemasok' => ['admin', 'petugas'],
        'pembeli' => ['admin'],
        'transaksi' => ['admin', 'petugas', 'pengguna'],
        'laporan' => ['admin']
    ];
    
    if(isset($access[$page]) && !in_array($role, $access[$page])) {
        header('Location: dashboard.php');
        exit();
    }
}

// Log aktivitas
function logActivity($aktivitas, $deskripsi = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO log_aktivitas (id_user, aktivitas, deskripsi, ip_address) VALUES (?, ?, ?, ?)");
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $stmt->execute([$_SESSION['user_id'], $aktivitas, $deskripsi, $ip]);
    } catch(PDOException $e) {
        // Silent fail
    }
}

// Set timezone
date_default_timezone_set('Asia/Jakarta');
?>