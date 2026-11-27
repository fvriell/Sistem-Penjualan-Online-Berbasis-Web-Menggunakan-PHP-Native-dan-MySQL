<?php
require "layout/header.php";
require "../functions/produk.php";

$produk = getProduk();
$rows = [];
while ($row = mysqli_fetch_assoc($produk)) {
    $rows[] = $row;
}

require "layout/navbar.php";
?>

<style>
/* ── SHOPEE-STYLE MODAL OVERRIDES ── */
.modal-shopee {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.8); backdrop-filter: blur(10px);
    z-index: 9999; align-items: center; justify-content: center; padding: 16px;
}
.modal-shopee.active { display: flex; }
.modal-shopee-box {
    background: var(--bg-card); border: 1px solid var(--border);
    border-radius: 20px; width: 100%; max-width: 860px; max-height: 92vh;
    overflow-y: auto; display: grid; grid-template-columns: 420px 1fr;
    box-shadow: 0 40px 100px rgba(0,0,0,0.8);
    animation: modalIn 0.25s ease;
}

/* LEFT — gambar besar */
.ms-img-col {
    position: sticky; top: 0; background: var(--bg-card2);
    border-radius: 20px 0 0 20px; overflow: hidden;
    height: 100%; min-height: 420px; max-height: 520px;
    display: flex; align-items: center; justify-content: center;
}
.ms-img-col img { width: 100%; height: 100%; object-fit: cover; }
.ms-img-placeholder { color: var(--text-3); font-size: 5rem; }

/* RIGHT — info */
.ms-info-col {
    padding: 28px 26px 24px;
    display: flex; flex-direction: column; gap: 0;
    overflow-y: auto;
}
.ms-close {
    position: absolute; top: 14px; right: 16px;
    background: rgba(255,255,255,0.1); border: none; color: #fff;
    width: 34px; height: 34px; border-radius: 50%; cursor: pointer;
    font-size: 16px; display: flex; align-items: center; justify-content: center;
    z-index: 10; transition: background 0.2s;
}
.ms-close:hover { background: rgba(255,255,255,0.22); }

.ms-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(124,58,237,0.18); color: #a78bfa;
    font-size: 0.72rem; font-weight: 700;
    padding: 3px 11px; border-radius: 20px;
    margin-bottom: 10px; width: fit-content;
}
.ms-name { font-size: 1.2rem; font-weight: 800; color: #fff; line-height: 1.4; margin-bottom: 14px; }
.ms-price { font-size: 2rem; font-weight: 800; color: #a78bfa; margin-bottom: 4px; }
.ms-stok { font-size: 0.82rem; font-weight: 600; color: var(--green); margin-bottom: 18px; }
.ms-stok.habis { color: var(--red); }

.ms-divider { height: 1px; background: var(--border); margin: 14px 0; }

.ms-section-label {
    font-size: 0.72rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.8px;
    color: var(--text-3); margin-bottom: 8px;
}
.ms-desc {
    font-size: 0.86rem; color: var(--text-2); line-height: 1.75;
    margin-bottom: 18px;
}

/* ── JUMLAH COUNTER ── */
.ms-qty-label { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: var(--text-3); margin-bottom: 10px; }
.ms-qty-row { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
.ms-qty-ctrl { display: flex; align-items: center; background: rgba(255,255,255,0.05); border: 1px solid var(--border); border-radius: 10px; overflow: hidden; }
.ms-qty-btn {
    width: 36px; height: 36px; border: none; background: transparent;
    color: #fff; font-size: 1.2rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.15s; font-weight: 600;
}
.ms-qty-btn:hover { background: rgba(124,58,237,0.25); }
.ms-qty-btn:disabled { color: var(--text-3); cursor: not-allowed; }
.ms-qty-input {
    width: 48px; text-align: center; background: transparent;
    border: none; color: #fff; font-size: 0.95rem; font-weight: 700;
    outline: none; padding: 0;
}
.ms-qty-input::-webkit-inner-spin-button { -webkit-appearance: none; }
.ms-stok-hint { font-size: 0.78rem; color: var(--text-3); }

/* ── ACTIONS ── */
.ms-actions { display: flex; gap: 10px; margin-top: auto; }
.ms-btn-cart {
    flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 12px 20px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff; font-weight: 700; font-size: 0.9rem;
    border-radius: var(--radius-sm); border: none; cursor: pointer;
    box-shadow: 0 4px 16px var(--accent-glow);
    transition: opacity 0.2s, transform 0.15s; text-decoration: none;
}
.ms-btn-cart:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
.ms-btn-cart.disabled { background: rgba(255,255,255,0.08); color: var(--text-3); box-shadow: none; cursor: not-allowed; transform: none; }

/* Flash message */
.flash-banner {
    background: rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.3);
    color: #6ee7b7; border-radius: 10px; padding: 12px 18px;
    font-weight: 600; font-size: 0.88rem; margin-bottom: 20px;
    display: flex; align-items: center; gap: 10px;
    animation: fadeOut 0.5s ease 3s forwards;
}
@keyframes fadeOut { to { opacity: 0; pointer-events: none; } }

@media (max-width: 700px) {
    .modal-shopee-box { grid-template-columns: 1fr; max-width: 100%; }
    .ms-img-col { border-radius: 20px 20px 0 0; min-height: 220px; max-height: 260px; position: relative; }
}
</style>

<div class="container page-content">

    <div class="mb-4">
        <h1 class="section-title">🛍️ Daftar Produk</h1>
        <p class="section-sub">Klik gambar produk untuk melihat detail dan tambah ke keranjang</p>
    </div>

    <?php if (!empty($_SESSION['_flash'])): ?>
    <div class="flash-banner">
        <i class="bi bi-check-circle-fill"></i>
        <?= htmlspecialchars($_SESSION['_flash']); ?>
    </div>
    <?php unset($_SESSION['_flash']); endif; ?>

    <?php if (empty($rows)): ?>
    <div class="empty-state">
        <i class="bi bi-box-seam"></i>
        <p>Belum ada produk tersedia saat ini.</p>
    </div>
    <?php else: ?>

    <div class="product-grid fx-stagger">
        <?php foreach ($rows as $row): ?>
        <div class="product-card" onclick="bukaModal(<?= $row['id_produk']; ?>)">

            <div class="product-card-img-wrap">
                <?php if ($row['gambar']): ?>
                <img src="../uploads/produk/<?= htmlspecialchars($row['gambar']); ?>"
                     class="product-card-img" alt="<?= htmlspecialchars($row['nama_produk']); ?>">
                <?php else: ?>
                <div class="product-card-img-placeholder"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <span class="badge-kategori">
                    <i class="bi bi-tag-fill"></i>
                    <?= htmlspecialchars($row['nama_kategori']); ?>
                </span>
            </div>

            <div class="product-card-body">
                <div class="product-card-name"><?= htmlspecialchars($row['nama_produk']); ?></div>
                <div class="product-card-desc"><?= htmlspecialchars($row['deskripsi']); ?></div>
                <div class="product-card-price">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></div>
                <div class="product-card-stok <?= $row['stok'] > 0 ? 'tersedia' : 'habis'; ?>">
                    <i class="bi bi-<?= $row['stok'] > 0 ? 'check-circle' : 'x-circle'; ?>"></i>
                    <?= $row['stok'] > 0 ? 'Stok: ' . $row['stok'] : 'Stok Habis'; ?>
                </div>
                <button class="btn-cart" onclick="event.stopPropagation(); bukaModal(<?= $row['id_produk']; ?>)">
                    <i class="bi bi-<?= $row['stok'] > 0 ? 'cart-plus' : 'x-circle'; ?>"></i>
                    <?= $row['stok'] > 0 ? 'Tambah ke Keranjang' : 'Stok Habis'; ?>
                </button>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>

<!-- ── SHOPEE-STYLE MODAL ── -->
<div class="modal-shopee" id="productModal" onclick="tutupModalLuar(event)">
    <div class="modal-shopee-box" id="modalBox" style="position:relative;">
        <button class="ms-close" onclick="closeModal()"><i class="bi bi-x-lg"></i></button>

        <!-- Kiri: gambar -->
        <div class="ms-img-col" id="modalImgCol">
            <div id="modalImgContent" style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-image ms-img-placeholder"></i>
            </div>
        </div>

        <!-- Kanan: info + qty + action -->
        <div class="ms-info-col" id="modalInfoCol">
            <div id="modalContent">
                <p style="color:var(--text-3);">Memuat...</p>
            </div>
        </div>
    </div>
</div>

<script>
const products = <?= json_encode($rows); ?>;
let currentStok = 0;
let currentId   = 0;

function bukaModal(id) {
    const p = products.find(x => x.id_produk == id);
    if (!p) return;
    currentStok = parseInt(p.stok) || 0;
    currentId   = p.id_produk;

    // Gambar
    const imgCol = document.getElementById('modalImgContent');
    if (p.gambar && p.gambar.trim() !== '') {
        imgCol.innerHTML = `<img src="../uploads/produk/${esc(p.gambar)}" style="width:100%;height:100%;object-fit:cover;">`;
    } else {
        imgCol.innerHTML = `<i class="bi bi-image ms-img-placeholder"></i>`;
    }

    // Stok badge
    const stokHtml = currentStok > 0
        ? `<div class="ms-stok"><i class="bi bi-check-circle"></i> Tersedia &nbsp;·&nbsp; Stok ${currentStok} item</div>`
        : `<div class="ms-stok habis"><i class="bi bi-x-circle"></i> Stok Habis</div>`;

    // Qty + aksi (hanya jika stok ada)
    const qtyHtml = currentStok > 0 ? `
        <div class="ms-divider"></div>
        <div class="ms-qty-label">Jumlah</div>
        <div class="ms-qty-row">
            <div class="ms-qty-ctrl">
                <button class="ms-qty-btn" id="btnMinus" onclick="ubahQty(-1)">−</button>
                <input class="ms-qty-input" id="qtyInput" type="number" value="1" min="1" max="${currentStok}" onchange="validasiQty()">
                <button class="ms-qty-btn" id="btnPlus" onclick="ubahQty(1)">+</button>
            </div>
            <span class="ms-stok-hint">Maks. ${currentStok} item</span>
        </div>
        <div class="ms-actions">
            <button class="ms-btn-cart" onclick="tambahKeranjang()">
                <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
            </button>
        </div>
    ` : `
        <div class="ms-divider"></div>
        <div class="ms-actions">
            <button class="ms-btn-cart disabled" disabled>
                <i class="bi bi-x-circle"></i> Stok Habis
            </button>
        </div>
    `;

    document.getElementById('modalContent').innerHTML = `
        <div class="ms-badge"><i class="bi bi-tag-fill"></i> ${esc(p.nama_kategori)}</div>
        <div class="ms-name">${esc(p.nama_produk)}</div>
        <div class="ms-price">Rp ${fmtRp(p.harga)}</div>
        ${stokHtml}
        <div class="ms-divider"></div>
        <div class="ms-section-label">Deskripsi Produk</div>
        <div class="ms-desc">${esc(p.deskripsi) || '<span style="color:var(--text-3)">Tidak ada deskripsi.</span>'}</div>
        ${qtyHtml}
    `;

    document.getElementById('productModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function ubahQty(delta) {
    const inp = document.getElementById('qtyInput');
    let val = parseInt(inp.value) || 1;
    val = Math.min(Math.max(val + delta, 1), currentStok);
    inp.value = val;
    updateBtns(val);
}

function validasiQty() {
    const inp = document.getElementById('qtyInput');
    let val = parseInt(inp.value) || 1;
    val = Math.min(Math.max(val, 1), currentStok);
    inp.value = val;
    updateBtns(val);
}

function updateBtns(val) {
    const minus = document.getElementById('btnMinus');
    const plus  = document.getElementById('btnPlus');
    if (minus) minus.disabled = val <= 1;
    if (plus)  plus.disabled  = val >= currentStok;
}

function tambahKeranjang() {
    const jumlah = parseInt(document.getElementById('qtyInput').value) || 1;
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'tambah_keranjang.php';
    form.innerHTML = `
        <input name="id_produk" value="${currentId}">
        <input name="jumlah"    value="${jumlah}">
    `;
    document.body.appendChild(form);
    form.submit();
}

function tutupModalLuar(e) {
    if (e.target === document.getElementById('productModal')) closeModal();
}

function closeModal() {
    document.getElementById('productModal').classList.remove('active');
    document.body.style.overflow = '';
}

function esc(s) {
    const d = document.createElement('div');
    d.textContent = s || '';
    return d.innerHTML;
}

function fmtRp(n) {
    return parseInt(n).toLocaleString('id-ID');
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

<?php require "layout/footer.php"; ?>
