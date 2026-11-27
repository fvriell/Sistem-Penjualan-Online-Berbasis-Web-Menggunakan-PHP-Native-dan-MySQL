<?php
$base = dirname(__DIR__); // = /path/to/online-shop/user

if (session_status() == PHP_SESSION_NONE) {
    require_once $base . "/../config/session.php";
}
if (!isset($conn)) {
    require_once $base . "/../config/koneksi.php";
}
if (!function_exists('cekUser')) {
    require_once $base . "/../functions/auth.php";
}

cekUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
/* ===================================================
   BASE DARK THEME
   =================================================== */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Plus Jakarta Sans', Arial, sans-serif;
    background: #0f0f1a !important;
    color: #fff;
    min-height: 100vh;
}

a { text-decoration: none; color: inherit; }
.btn { border-radius: 10px; }

/* ===================================================
   USER THEME  (Dark + Purple/Blue)
   =================================================== */
:root {
    --bg-base:    #0f0f1a;
    --bg-card:    #16162a;
    --bg-card2:   #1c1c35;
    --bg-hover:   #22224a;
    --border:     rgba(255,255,255,0.08);
    --accent:     #7c3aed;
    --accent2:    #2563eb;
    --accent-glow:rgba(124,58,237,0.35);
    --green:      #10b981;
    --red:        #ef4444;
    --orange:     #f59e0b;
    --text-1:     #ffffff;
    --text-2:     rgba(255,255,255,0.65);
    --text-3:     rgba(255,255,255,0.35);
    --radius:     16px;
    --radius-sm:  10px;
}

/* ── NAVBAR ── */
.navbar {
    background: rgba(15,15,26,0.97) !important;
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
    box-shadow: 0 2px 24px rgba(0,0,0,0.4);
    padding: 12px 0;
}
.navbar-brand {
    font-weight: 800;
    font-size: 1.2rem;
    background: linear-gradient(135deg, #a78bfa, #60a5fa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    letter-spacing: -0.3px;
}
.navbar .nav-link {
    color: var(--text-2) !important;
    font-weight: 600;
    font-size: 0.88rem;
    padding: 7px 14px !important;
    border-radius: var(--radius-sm);
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 6px;
}
.navbar .nav-link:hover {
    color: #fff !important;
    background: rgba(124,58,237,0.15);
}
.navbar .nav-link.text-danger { color: #fca5a5 !important; }
.navbar .nav-link.text-danger:hover { background: rgba(239,68,68,0.12); }
.navbar-toggler { border-color: var(--border); }

/* ── PAGE WRAPPER ── */
.page-content { padding: 40px 0 80px; }

/* ── SECTION TITLE ── */
.section-title {
    font-size: 1.6rem;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: #fff;
    margin-bottom: 4px;
}
.section-sub { color: var(--text-2); font-size: 0.9rem; margin-bottom: 32px; }

/* ── WELCOME BANNER ── */
.welcome-banner {
    background: linear-gradient(135deg, #1a1a3e 0%, #16213e 50%, #0f3460 100%);
    border: 1px solid rgba(124,58,237,0.25);
    border-radius: var(--radius);
    padding: 32px;
    position: relative;
    overflow: hidden;
    margin-bottom: 32px;
}
.welcome-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(255,255,255,.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.03) 1px, transparent 1px);
    background-size: 40px 40px;
}
.welcome-banner-content { position: relative; z-index: 1; }
.welcome-title { font-size: 1.5rem; font-weight: 800; color: #fff; margin-bottom: 6px; }
.welcome-sub { color: rgba(255,255,255,0.5); font-size: 0.9rem; margin-bottom: 20px; }

/* ── STAT CARDS ── */
.stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 24px;
    display: flex;
    align-items: flex-start;
    gap: 16px;
    transition: transform 0.2s, border-color 0.2s;
}
.stat-card:hover { transform: translateY(-3px); border-color: rgba(124,58,237,0.35); }
.stat-icon {
    width: 52px; height: 52px;
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
}
.stat-icon.purple { background: rgba(124,58,237,0.2); color: #a78bfa; }
.stat-icon.blue   { background: rgba(37,99,235,0.2);  color: #60a5fa; }
.stat-icon.green  { background: rgba(16,185,129,0.2); color: #34d399; }
.stat-label {
    font-size: 0.78rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.6px;
    color: var(--text-3); margin-bottom: 4px;
}
.stat-value { font-size: 2rem; font-weight: 800; color: #fff; line-height: 1; }

/* ── PRODUCT GRID ── */
.product-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 24px;
}
.product-card {
    background: var(--bg-card);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
    cursor: pointer;
    display: flex; flex-direction: column;
    position: relative;
}
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 48px rgba(0,0,0,0.5), 0 0 0 1px rgba(124,58,237,0.4);
    border-color: rgba(124,58,237,0.4);
}
.product-card-img { width: 100%; height: 220px; object-fit: cover; display: block; transition: transform 0.4s; }
.product-card:hover .product-card-img { transform: scale(1.04); }
.product-card-img-wrap { overflow: hidden; position: relative; flex-shrink: 0; }
.product-card-img-placeholder {
    width: 100%; height: 220px;
    background: var(--bg-card2);
    display: flex; align-items: center; justify-content: center;
    color: var(--text-3); font-size: 3rem;
}
.badge-kategori {
    position: absolute; top: 12px; left: 12px;
    background: rgba(124,58,237,0.85); color: #fff;
    font-size: 0.72rem; font-weight: 700;
    padding: 3px 10px; border-radius: 20px;
    backdrop-filter: blur(4px); letter-spacing: 0.3px;
}
.product-card-body { padding: 18px; display: flex; flex-direction: column; flex: 1; }
.product-card-name {
    font-size: 0.97rem; font-weight: 700; color: #fff;
    margin-bottom: 6px; line-height: 1.4;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
}
.product-card-desc {
    font-size: 0.82rem; color: var(--text-2);
    margin-bottom: 14px; line-height: 1.5;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden; flex: 1;
}
.product-card-price { font-size: 1.15rem; font-weight: 800; color: #a78bfa; margin-bottom: 6px; }
.product-card-stok { font-size: 0.78rem; color: var(--text-3); margin-bottom: 14px; }
.product-card-stok.habis { color: var(--red); }
.product-card-stok.tersedia { color: var(--green); }

/* ── BUTTONS ── */
.btn-cart {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    padding: 10px 16px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff; font-weight: 700; font-size: 0.88rem;
    border-radius: var(--radius-sm); border: none; cursor: pointer;
    transition: opacity 0.2s, transform 0.15s;
    box-shadow: 0 4px 16px var(--accent-glow);
    text-decoration: none; width: 100%;
}
.btn-cart:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
.btn-cart.disabled, .btn-cart:disabled {
    background: rgba(255,255,255,0.08); color: var(--text-3);
    box-shadow: none; cursor: not-allowed; transform: none;
}
.btn-primary-custom {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff; font-weight: 700; font-size: 0.9rem;
    border-radius: var(--radius-sm); border: none; cursor: pointer;
    box-shadow: 0 4px 16px var(--accent-glow);
    transition: opacity 0.2s, transform 0.15s; text-decoration: none;
}
.btn-primary-custom:hover { opacity: 0.88; transform: translateY(-1px); color: #fff; }
.btn-danger-custom {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 16px;
    background: rgba(239,68,68,0.12); color: #fca5a5;
    font-weight: 600; font-size: 0.82rem;
    border-radius: var(--radius-sm); border: 1px solid rgba(239,68,68,0.25);
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.btn-danger-custom:hover { background: rgba(239,68,68,0.22); color: #fca5a5; }
.btn-secondary-custom {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px;
    background: rgba(255,255,255,0.06); color: var(--text-2);
    font-weight: 600; font-size: 0.9rem;
    border-radius: var(--radius-sm); border: 1px solid var(--border);
    cursor: pointer; transition: all 0.2s; text-decoration: none;
}
.btn-secondary-custom:hover { background: rgba(255,255,255,0.1); color: #fff; }

/* ── PRODUCT MODAL ── */
.modal-overlay {
    display: none; position: fixed; inset: 0;
    background: rgba(0,0,0,0.75); backdrop-filter: blur(8px);
    z-index: 9999; align-items: center; justify-content: center; padding: 20px;
}
.modal-overlay.active { display: flex; }
.modal-box {
    background: var(--bg-card); border: 1px solid var(--border);
    border-radius: 20px; width: 100%; max-width: 820px; max-height: 90vh;
    overflow-y: auto; display: grid; grid-template-columns: 1fr 1fr;
    box-shadow: 0 32px 80px rgba(0,0,0,0.7);
    animation: modalIn 0.25s ease;
}
@keyframes modalIn {
    from { opacity: 0; transform: scale(0.94) translateY(20px); }
    to   { opacity: 1; transform: scale(1) translateY(0); }
}
.modal-img-col {
    position: relative; background: var(--bg-card2);
    border-radius: 20px 0 0 20px; overflow: hidden;
    min-height: 360px; display: flex; align-items: center; justify-content: center;
}
.modal-img-col img { width: 100%; height: 100%; object-fit: cover; display: block; }
.modal-img-placeholder { color: var(--text-3); font-size: 4rem; }
.modal-info-col { padding: 32px 28px; display: flex; flex-direction: column; }
.modal-close {
    position: absolute; top: 16px; right: 16px;
    background: rgba(255,255,255,0.08); border: none; color: #fff;
    width: 36px; height: 36px; border-radius: 50%; cursor: pointer;
    font-size: 18px; display: flex; align-items: center; justify-content: center;
    z-index: 10; transition: background 0.2s;
}
.modal-close:hover { background: rgba(255,255,255,0.18); }
.modal-badge {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(124,58,237,0.18); color: #a78bfa;
    font-size: 0.75rem; font-weight: 700;
    padding: 4px 12px; border-radius: 20px;
    margin-bottom: 14px; width: fit-content;
}
.modal-name { font-size: 1.25rem; font-weight: 800; color: #fff; margin-bottom: 16px; line-height: 1.4; }
.modal-price { font-size: 1.8rem; font-weight: 800; color: #a78bfa; margin-bottom: 6px; }
.modal-stok { font-size: 0.83rem; color: var(--green); font-weight: 600; margin-bottom: 20px; }
.modal-stok.habis { color: var(--red); }
.modal-divider { height: 1px; background: var(--border); margin: 18px 0; }
.modal-desc-label {
    font-size: 0.75rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.8px;
    color: var(--text-3); margin-bottom: 8px;
}
.modal-desc { font-size: 0.88rem; color: var(--text-2); line-height: 1.7; flex: 1; margin-bottom: 24px; }
.modal-actions { display: flex; gap: 10px; margin-top: auto; }
.modal-actions .btn-cart { flex: 1; }

/* ── CART TABLE ── */
.cart-wrap {
    background: var(--bg-card); border: 1px solid var(--border);
    border-radius: var(--radius); overflow: hidden;
}
.cart-table { width: 100%; border-collapse: collapse; }
.cart-table th {
    background: var(--bg-card2); color: var(--text-2);
    font-size: 0.78rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.6px;
    padding: 14px 20px; border-bottom: 1px solid var(--border); text-align: left;
}
.cart-table td {
    padding: 16px 20px; border-bottom: 1px solid var(--border);
    color: #fff; font-size: 0.9rem; vertical-align: middle;
}
.cart-table tr:last-child td { border-bottom: none; }
.cart-table tr:hover td { background: rgba(255,255,255,0.02); }
.cart-table .price-col { color: #a78bfa; font-weight: 700; }
.cart-summary {
    background: var(--bg-card2); border: 1px solid var(--border);
    border-radius: var(--radius); padding: 24px;
}
.cart-total-label { font-size: 0.8rem; color: var(--text-3); text-transform: uppercase; letter-spacing: 0.8px; font-weight: 700; }
.cart-total-val { font-size: 1.8rem; font-weight: 800; color: #a78bfa; margin: 4px 0 20px; }

/* ── TRANSAKSI TABLE ── */
.transaksi-table {
    width: 100%; border-collapse: collapse;
    background: var(--bg-card); border-radius: var(--radius);
    overflow: hidden; border: 1px solid var(--border);
}
.transaksi-table th {
    background: var(--bg-card2); color: var(--text-2);
    font-size: 0.78rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.6px;
    padding: 14px 20px; border-bottom: 1px solid var(--border); text-align: left;
}
.transaksi-table td {
    padding: 14px 20px; border-bottom: 1px solid var(--border);
    color: #fff; font-size: 0.88rem; vertical-align: middle;
}
.transaksi-table tr:last-child td { border-bottom: none; }
.transaksi-table tr:hover td { background: rgba(255,255,255,0.02); }

/* ── STATUS BADGES ── */
.status-badge {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 0.75rem; font-weight: 700; padding: 4px 12px; border-radius: 20px;
}
.status-badge.menunggu   { background: rgba(245,158,11,0.15); color: #fcd34d; }
.status-badge.diproses   { background: rgba(37,99,235,0.15);  color: #93c5fd; }
.status-badge.selesai    { background: rgba(16,185,129,0.15); color: #6ee7b7; }
.status-badge.dibatalkan { background: rgba(239,68,68,0.15);  color: #fca5a5; }

/* ── EMPTY STATE ── */
.empty-state { text-align: center; padding: 64px 24px; color: var(--text-3); }
.empty-state i { font-size: 3.5rem; display: block; margin-bottom: 16px; }
.empty-state p { font-size: 1rem; margin-bottom: 20px; color: var(--text-2); }

/* ── FLASH REDIRECT ── */
.flash-redirect-wrap {
    min-height: calc(100vh - 70px);
    display: flex; align-items: center; justify-content: center;
}
.flash-box {
    text-align: center; background: var(--bg-card);
    border: 1px solid var(--border); border-radius: var(--radius);
    padding: 48px 40px; max-width: 360px;
}
.flash-icon { font-size: 3rem; color: var(--green); margin-bottom: 16px; }
.flash-msg { color: #fff; font-size: 1rem; margin-bottom: 24px; line-height: 1.6; }
.btn-flash {
    display: inline-block; padding: 10px 24px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #fff; font-weight: 700; border-radius: var(--radius-sm);
    text-decoration: none; font-size: 0.9rem;
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .modal-box { grid-template-columns: 1fr; max-width: 100%; }
    .modal-img-col { border-radius: 20px 20px 0 0; min-height: 220px; }
    .product-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
}
@media (max-width: 480px) {
    .product-grid { grid-template-columns: 1fr; }
}

/* ════════════════════════════════════════════════════════════
   ANIMATIONS & AMBIENT MOTION
   ════════════════════════════════════════════════════════════ */

/* Ambient drifting glow blobs behind every page */
body { position: relative; overflow-x: hidden; }
body::before, body::after {
    content: '';
    position: fixed;
    border-radius: 50%;
    filter: blur(70px);
    pointer-events: none;
    z-index: 0;
    opacity: 0.55;
}
body::before {
    width: 420px; height: 420px;
    background: radial-gradient(circle, rgba(124,58,237,0.22), transparent 70%);
    top: -120px; left: -100px;
    animation: ambientFloat1 16s ease-in-out infinite;
}
body::after {
    width: 360px; height: 360px;
    background: radial-gradient(circle, rgba(37,99,235,0.18), transparent 70%);
    bottom: -100px; right: -80px;
    animation: ambientFloat2 18s ease-in-out infinite;
}
@keyframes ambientFloat1 {
    0%,100% { transform: translate(0,0) scale(1); }
    50%      { transform: translate(60px,40px) scale(1.1); }
}
@keyframes ambientFloat2 {
    0%,100% { transform: translate(0,0) scale(1); }
    50%      { transform: translate(-50px,-30px) scale(1.12); }
}
.navbar, .page-content, .container { position: relative; z-index: 1; }

/* ── ENTRANCE / STAGGER ── */
@keyframes fxIn {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}
.fx-stagger > * {
    animation: fxIn .55s cubic-bezier(.22,.61,.36,1) both;
}
.fx-stagger > *:nth-child(1)  { animation-delay: .02s; }
.fx-stagger > *:nth-child(2)  { animation-delay: .07s; }
.fx-stagger > *:nth-child(3)  { animation-delay: .12s; }
.fx-stagger > *:nth-child(4)  { animation-delay: .17s; }
.fx-stagger > *:nth-child(5)  { animation-delay: .22s; }
.fx-stagger > *:nth-child(6)  { animation-delay: .27s; }
.fx-stagger > *:nth-child(7)  { animation-delay: .32s; }
.fx-stagger > *:nth-child(8)  { animation-delay: .37s; }
.fx-stagger > *:nth-child(9)  { animation-delay: .42s; }
.fx-stagger > *:nth-child(n+10) { animation-delay: .46s; }

.section-title, .welcome-banner { animation: fxIn .45s ease both; }

/* Product card image subtle float-in + nicer hover */
.product-card { will-change: transform; }
.product-card:hover .badge-kategori { transform: translateY(-1px); }

/* Animated gradient sweep on cart/primary buttons (hover) */
.btn-cart, .btn-primary-custom, .ms-btn-cart {
    background-size: 160% 160%;
    transition: opacity 0.2s, transform 0.15s, background-position .4s ease;
}
.btn-cart:hover, .btn-primary-custom:hover, .ms-btn-cart:hover {
    background-position: 100% 0;
}

/* ── RIPPLE EFFECT ── */
.fx-ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,0.45);
    transform: scale(0);
    animation: fxRipple .6s ease-out;
    pointer-events: none;
}
@keyframes fxRipple { to { transform: scale(1); opacity: 0; } }

/* ── SCROLL REVEAL (below the fold) ── */
.fx-armed { opacity: 0; transform: translateY(20px); }
.fx-scroll { transition: opacity .55s ease, transform .55s ease; }
.fx-scroll.fx-in-view { opacity: 1; transform: translateY(0); }

/* Count-up number ticking feel */
.stat-value, .sc-number { font-variant-numeric: tabular-nums; }

@media (prefers-reduced-motion: reduce) {
    body::before, body::after { animation: none !important; }
    .fx-stagger > *, .section-title, .welcome-banner { animation: none !important; }
    .fx-armed { opacity: 1; transform: none; }
}
    </style>
</head>
<body>
