<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            <i class="bi bi-bag-heart-fill"></i> Online Shop
        </a>
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="bi bi-house"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="produk.php"><i class="bi bi-grid"></i> Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="keranjang.php"><i class="bi bi-cart3"></i> Keranjang</a></li>
                <li class="nav-item"><a class="nav-link" href="transaksi.php"><i class="bi bi-receipt"></i> Transaksi</a></li>
                <li class="nav-item ms-2"><a class="nav-link text-danger" href="../logout.php"><i class="bi bi-box-arrow-right"></i> Keluar</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- Flash message -->
<?php if (!empty($_SESSION['_flash'])): ?>
<div id="flashMsg" style="
    position:fixed; top:80px; right:24px; z-index:9999;
    background:#16162a; border:1px solid rgba(124,58,237,0.4);
    color:#fff; padding:14px 20px 14px 16px;
    border-radius:12px; box-shadow:0 8px 32px rgba(0,0,0,0.5);
    display:flex; align-items:center; gap:10px;
    font-family:'Plus Jakarta Sans',Arial,sans-serif;
    font-size:0.9rem; font-weight:600;
    animation: slideIn 0.3s ease;
    max-width:340px;
">
    <span style="color:#10b981;font-size:1.3rem;"><i class="bi bi-check-circle-fill"></i></span>
    <?= htmlspecialchars($_SESSION['_flash']); ?>
    <button onclick="document.getElementById('flashMsg').remove()" style="
        margin-left:auto; background:none; border:none; color:rgba(255,255,255,0.4);
        cursor:pointer; font-size:18px; padding:0 0 0 8px; line-height:1;
    ">&times;</button>
</div>
<style>
@keyframes slideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }
</style>
<script>setTimeout(()=>{const el=document.getElementById('flashMsg');if(el)el.remove();},3000);</script>
<?php unset($_SESSION['_flash']); ?>
<?php endif; ?>
