<?php
$isSubfolder = (basename(dirname($_SERVER['SCRIPT_FILENAME'])) !== 'admin');
$base        = $isSubfolder ? '../' : '';
$logoutBase  = $isSubfolder ? '../../' : '../';
$current     = basename($_SERVER['SCRIPT_FILENAME']);
$currentDir  = basename(dirname($_SERVER['SCRIPT_FILENAME']));

function isActive($dir, $file, $currentDir, $currentFile, $base) {
    if ($dir && $currentDir === $dir) return 'active';
    if (!$dir && $currentFile === $file && $currentDir === 'admin') return 'active';
    return '';
}
?>

<div class="sidebar" id="adminSidebar">

    <!-- BRAND -->
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon">
            <i class="bi bi-shop"></i>
        </div>
        <div class="sidebar-brand-text">
            <span class="sidebar-brand-name">Online Shop</span>
            <span class="sidebar-brand-sub">Admin Panel</span>
        </div>
    </div>

    <!-- NAV -->
    <div class="sidebar-nav">
        <div class="sidebar-nav-label">Menu</div>

        <a href="<?= $base ?>dashboard.php"
           class="sidebar-link <?= isActive('', 'dashboard.php', $currentDir, $current, $base); ?>">
            <span class="sl-icon"><i class="bi bi-speedometer2"></i></span>
            <span class="sl-text">Dashboard</span>
        </a>

        <a href="<?= $base ?>kategori/index.php"
           class="sidebar-link <?= isActive('kategori', '', $currentDir, $current, $base); ?>">
            <span class="sl-icon"><i class="bi bi-tags"></i></span>
            <span class="sl-text">Kategori</span>
        </a>

        <a href="<?= $base ?>produk/index.php"
           class="sidebar-link <?= isActive('produk', '', $currentDir, $current, $base); ?>">
            <span class="sl-icon"><i class="bi bi-box-seam"></i></span>
            <span class="sl-text">Produk</span>
        </a>

        <a href="<?= $base ?>users/index.php"
           class="sidebar-link <?= isActive('users', '', $currentDir, $current, $base); ?>">
            <span class="sl-icon"><i class="bi bi-people"></i></span>
            <span class="sl-text">User</span>
        </a>

        <a href="<?= $base ?>transaksi/index.php"
           class="sidebar-link <?= isActive('transaksi', '', $currentDir, $current, $base); ?>">
            <span class="sl-icon"><i class="bi bi-receipt"></i></span>
            <span class="sl-text">Transaksi</span>
        </a>

        <div class="sidebar-divider"></div>

        <a href="<?= $logoutBase ?>logout.php" class="sidebar-link sidebar-logout">
            <span class="sl-icon"><i class="bi bi-box-arrow-right"></i></span>
            <span class="sl-text">Logout</span>
        </a>
    </div>
</div>

<style>
/* ══ SIDEBAR BRAND ══ */
.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px 20px 18px;
    border-bottom: 1px solid rgba(255,255,255,0.07);
    position: relative;
    overflow: hidden;
}
/* shine sweep animation */
.sidebar-brand::after {
    content: '';
    position: absolute;
    top: 0; left: -80%;
    width: 60%; height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.06), transparent);
    animation: brandShine 4s ease-in-out infinite;
}
@keyframes brandShine {
    0%,100% { left: -80%; }
    50% { left: 120%; }
}

.sidebar-brand-icon {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #7c3aed, #2563eb);
    display: flex; align-items: center; justify-content: center;
    font-size: 19px; color: #fff;
    box-shadow: 0 4px 16px rgba(124,58,237,0.5), 0 0 0 1px rgba(124,58,237,0.3);
    flex-shrink: 0;
    position: relative; z-index: 1;
    animation: iconPulse 3s ease-in-out infinite;
}
@keyframes iconPulse {
    0%,100% { box-shadow: 0 4px 16px rgba(124,58,237,0.5), 0 0 0 1px rgba(124,58,237,0.3); }
    50% { box-shadow: 0 4px 24px rgba(124,58,237,0.7), 0 0 0 2px rgba(124,58,237,0.4), 0 0 30px rgba(124,58,237,0.2); }
}

.sidebar-brand-text { position: relative; z-index: 1; }
.sidebar-brand-name {
    display: block;
    font-size: 1rem; font-weight: 800;
    background: linear-gradient(135deg, #c4b5fd, #93c5fd);
    -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.3px; line-height: 1.2;
}
.sidebar-brand-sub {
    display: block;
    font-size: 0.68rem; font-weight: 600;
    color: rgba(255,255,255,0.3);
    text-transform: uppercase; letter-spacing: 0.8px;
}

/* ══ SIDEBAR NAV ══ */
.sidebar-nav { padding: 16px 12px; }
.sidebar-nav-label {
    font-size: 0.65rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1.2px;
    color: rgba(255,255,255,0.2);
    padding: 6px 10px 10px;
}

.sidebar-link {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 10px 12px;
    border-radius: 11px;
    text-decoration: none;
    color: rgba(255,255,255,0.5);
    font-size: 0.87rem; font-weight: 600;
    transition: all .2s;
    margin-bottom: 3px;
    position: relative;
}
.sidebar-link:hover {
    background: rgba(124,58,237,0.15);
    color: #e9d5ff;
}
.sidebar-link.active {
    background: linear-gradient(135deg, rgba(124,58,237,0.25), rgba(37,99,235,0.15));
    color: #fff;
    border: 1px solid rgba(124,58,237,0.25);
}
.sidebar-link.active .sl-icon { color: #a78bfa; }

/* active indicator */
.sidebar-link.active::before {
    content: '';
    position: absolute;
    left: -12px; top: 50%;
    transform: translateY(-50%);
    width: 3px; height: 60%;
    background: linear-gradient(#a78bfa, #60a5fa);
    border-radius: 0 3px 3px 0;
}

.sl-icon {
    width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    border-radius: 8px;
    font-size: 15px;
    background: rgba(255,255,255,0.05);
    flex-shrink: 0;
    transition: all .2s;
}
.sidebar-link:hover .sl-icon {
    background: rgba(124,58,237,0.2);
    color: #c4b5fd;
}

.sidebar-divider {
    height: 1px;
    background: rgba(255,255,255,0.06);
    margin: 10px 0;
}

.sidebar-logout { color: rgba(252,165,165,0.6) !important; }
.sidebar-logout:hover {
    background: rgba(239,68,68,0.12) !important;
    color: #fca5a5 !important;
}
.sidebar-logout:hover .sl-icon {
    background: rgba(239,68,68,0.2) !important;
    color: #fca5a5 !important;
}
</style>
