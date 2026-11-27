<nav class="navbar navbar-expand-lg navbar-dark bg-dark navbar-custom">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">
            <i class="bi bi-speedometer2"></i> Admin Panel
        </span>
        <div class="ms-auto d-flex align-items-center">
            <span class="text-white me-3">
                Halo, <b><?= isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Admin'; ?></b>
            </span>
            <?php
            $isSubfolder = (basename(dirname($_SERVER['SCRIPT_FILENAME'])) !== 'admin');
            $logoutBase = $isSubfolder ? '../../' : '../';
            ?>
            <a href="<?= $logoutBase ?>logout.php" class="btn btn-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>
    </div>
</nav>
<!-- Flash message -->
<?php if (!empty($_SESSION['_flash'])): ?>
<div id="flashMsg" style="
    position:fixed; top:70px; right:24px; z-index:9999;
    background:#1e1e3a; border:1px solid rgba(124,58,237,0.4);
    color:#fff; padding:14px 20px 14px 16px;
    border-radius:12px; box-shadow:0 8px 32px rgba(0,0,0,0.4);
    display:flex; align-items:center; gap:10px;
    font-family:'Plus Jakarta Sans',Arial,sans-serif;
    font-size:0.9rem; font-weight:600;
    animation: slideIn 0.3s ease;
    max-width:340px;
">
    <span style="color:#a78bfa;font-size:1.2rem;">&#10003;</span>
    <?= htmlspecialchars($_SESSION['_flash']); ?>
    <button onclick="document.getElementById('flashMsg').remove()" style="
        margin-left:auto; background:none; border:none; color:rgba(255,255,255,0.4);
        cursor:pointer; font-size:16px; padding:0 0 0 8px; line-height:1;
    ">&times;</button>
</div>
<style>
@keyframes slideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }
</style>
<script>setTimeout(()=>{const el=document.getElementById('flashMsg');if(el)el.remove();},3500);</script>
<?php unset($_SESSION['_flash']); ?>
<?php endif; ?>
<!-- Wrapper konten utama, dibuka di sini, ditutup sebelum footer -->
<div class="content-wrapper">
