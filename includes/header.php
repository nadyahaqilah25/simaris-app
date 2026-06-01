<?php
require_once __DIR__ . '/functions.php';
requireLogin();

$user = currentUser();
$current_page = $current_page ?? '';
$page_title   = $page_title ?? ($pageTitle ?? 'Dashboard');
$page_subtitle = $page_subtitle ?? '';

// Hitung notifikasi belum dibaca
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifikasi WHERE (user_id=? OR user_id IS NULL) AND dibaca=0");
$stmt->execute([$user['id']]);
$unread = (int)$stmt->fetchColumn();

$initial = strtoupper(substr($user['nama_lengkap'] ?? 'U', 0, 1));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?> - <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="app">

    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="logo-box">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L4 5v6c0 5 3.5 9.5 8 11 4.5-1.5 8-6 8-11V5l-8-3z" stroke="#fff" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M8 12l3 3 5-6" stroke="#7eb6ff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <div>
                <h1>SIMARIS</h1>
                <p>Risk Management</p>
            </div>
        </div>

        <div class="sidebar-user">
            <div class="user-avatar"><?= $initial ?></div>
            <div class="user-info">
                <strong><?= e($user['nama_lengkap']) ?></strong>
                <span><?= formatRole($user['role']) ?></span>
            </div>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-title">Utama</div>
                <a href="<?= APP_URL ?>/dashboard.php" class="menu-item <?= $current_page==='dashboard'?'active':'' ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-title">Manajemen Risiko</div>
                <a href="<?= APP_URL ?>/pages/risiko.php" class="menu-item <?= $current_page==='risiko'?'active':'' ?>">
                    <i class="fas fa-clipboard-list"></i> Risk Register
                </a>
                <a href="<?= APP_URL ?>/pages/profil_risiko.php" class="menu-item <?= $current_page==='profil'?'active':'' ?>">
                    <i class="fas fa-file-alt"></i> Profil Risiko
                </a>
                <a href="<?= APP_URL ?>/pages/pemantauan.php" class="menu-item <?= $current_page==='pemantauan'?'active':'' ?>">
                    <i class="fas fa-eye"></i> Pemantauan & Reviu
                </a>
                <a href="<?= APP_URL ?>/pages/tindak_lanjut.php" class="menu-item <?= $current_page==='tindak_lanjut'?'active':'' ?>">
                    <i class="fas fa-tasks"></i> Tindak Lanjut
                </a>
            </div>

            <?php if (in_array($user['role'], ['admin','verifikator'])): ?>
            <div class="menu-section">
                <div class="menu-title">Verifikasi</div>
                <a href="<?= APP_URL ?>/pages/verifikasi.php" class="menu-item <?= $current_page==='verifikasi'?'active':'' ?>">
                    <i class="fas fa-check-circle"></i> Verifikasi Risiko
                </a>
            </div>
            <?php endif; ?>

            <div class="menu-section">
                <div class="menu-title">Pelaporan</div>
                <a href="<?= APP_URL ?>/pages/laporan.php" class="menu-item <?= $current_page==='laporan'?'active':'' ?>">
                    <i class="fas fa-chart-line"></i> Laporan & Export
                </a>
            </div>

            <?php if ($user['role'] === 'admin'): ?>
            <div class="menu-section">
                <div class="menu-title">Administrasi</div>
                <a href="<?= APP_URL ?>/pages/users.php" class="menu-item <?= $current_page==='users'?'active':'' ?>">
                    <i class="fas fa-users-cog"></i> Manajemen User
                </a>
                <a href="<?= APP_URL ?>/pages/unit.php" class="menu-item <?= $current_page==='unit'?'active':'' ?>">
                    <i class="fas fa-building"></i> Unit Kerja
                </a>
                <a href="<?= APP_URL ?>/pages/audit_trail.php" class="menu-item <?= $current_page==='audit'?'active':'' ?>">
                    <i class="fas fa-history"></i> Audit Trail
                </a>
            </div>
            <?php endif; ?>

            <div class="menu-section">
                <div class="menu-title">Akun</div>
                <a href="<?= APP_URL ?>/pages/profil.php" class="menu-item <?= $current_page==='profil_user'?'active':'' ?>">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
                <a href="<?= APP_URL ?>/logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </nav>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <div class="main">
        <header class="topbar">
            <div class="topbar-title">
                <h2><?= e($page_title) ?></h2>
                <?php if ($page_subtitle): ?><p><?= e($page_subtitle) ?></p><?php endif; ?>
            </div>
            <div class="topbar-actions">
                <button class="icon-btn" title="Pencarian"><i class="fas fa-search"></i></button>
                <button class="icon-btn" title="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <?php if ($unread > 0): ?><span class="notif-dot"></span><?php endif; ?>
                </button>
                <a href="<?= APP_URL ?>/pages/profil.php" class="icon-btn" title="Profil">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </header>

        <main class="content">
            <?php $flash = getFlash(); if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>">
                    <i class="fas fa-info-circle"></i> <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>
