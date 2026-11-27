<?php
require "config/session.php";
require "config/koneksi.php";
require "functions/helper.php";
require "functions/validasi.php";
require "functions/auth.php";

if (!empty($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') redirect("admin/dashboard.php");
    else redirect("user/dashboard.php");
}

$error = [];

if (isset($_POST['register'])) {
    $nama       = trim($_POST['nama'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($pesan = validasiKosong($nama, "Nama")) $error[] = $pesan;
    if ($pesan = validasiEmail($email))          $error[] = $pesan;
    if ($pesan = validasiPassword($password))    $error[] = $pesan;
    if ($password !== $konfirmasi)               $error[] = "Konfirmasi password tidak sama.";

    if (empty($error)) {
        $hasil = registerUser($_POST);
        if ($hasil === -1)    $error[] = "Email sudah digunakan.";
        elseif ($hasil > 0)   alertRedirect("Registrasi berhasil! Silakan login.", "login.php");
        else                  $error[] = "Registrasi gagal, coba lagi.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Online Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #0f0f1a;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 52%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            overflow: hidden;
        }

        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.35;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .blob-1 { width: 380px; height: 380px; background: #7c3aed; top: -80px; left: -80px; }
        .blob-2 { width: 280px; height: 280px; background: #2563eb; bottom: 60px; right: 40px; animation-delay: 2s; }
        .blob-3 { width: 200px; height: 200px; background: #db2777; top: 45%; left: 45%; animation-delay: 4s; }

        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(30px, -30px) scale(1.08); }
        }

        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 48px 48px;
            z-index: 1;
        }

        .left-content {
            position: relative; z-index: 2;
            text-align: center; padding: 48px;
        }

        .brand-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 32px rgba(124,58,237,.4);
        }
        .brand-icon i { font-size: 36px; color: #fff; }
        .brand-name { font-size: 2rem; font-weight: 800; color: #fff; letter-spacing: -0.5px; margin-bottom: 12px; }
        .brand-tagline { font-size: 1rem; color: rgba(255,255,255,.55); line-height: 1.6; max-width: 320px; margin: 0 auto 40px; }

        /* Step indicators */
        .steps { display: flex; flex-direction: column; gap: 20px; text-align: left; }
        .step { display: flex; align-items: flex-start; gap: 16px; }
        .step-num {
            width: 36px; height: 36px; flex-shrink: 0;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: 0.85rem;
        }
        .step-text h4 { color: #fff; font-size: 0.9rem; font-weight: 700; margin-bottom: 3px; }
        .step-text p  { color: rgba(255,255,255,.45); font-size: 0.82rem; line-height: 1.5; }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 48%;
            display: flex; align-items: center; justify-content: center;
            background: #0f0f1a;
            padding: 40px;
            overflow-y: auto;
        }

        .form-box { width: 100%; max-width: 420px; }
        .form-box h2 { font-size: 1.75rem; font-weight: 800; color: #fff; margin-bottom: 6px; letter-spacing: -0.5px; }
        .form-box .subtitle { color: rgba(255,255,255,.45); font-size: 0.9rem; margin-bottom: 32px; }

        .form-label { color: rgba(255,255,255,.7); font-size: 0.82rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 6px; display: block; }

        .input-wrap { position: relative; margin-bottom: 18px; }
        .input-wrap i.icon-left {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,.3); font-size: 16px; pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 13px 16px 13px 42px;
            color: #fff; font-size: 0.95rem; font-family: inherit;
            transition: border-color .2s, background .2s;
            outline: none;
        }
        .input-wrap input::placeholder { color: rgba(255,255,255,.25); }
        .input-wrap input:focus { border-color: #7c3aed; background: rgba(124,58,237,.1); }

        .hint { color: rgba(255,255,255,.3); font-size: 0.78rem; margin-top: 5px; }

        .btn-register {
            width: 100%; padding: 14px;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
            border: none; border-radius: 12px;
            color: #fff; font-size: 1rem; font-weight: 700; font-family: inherit;
            cursor: pointer; margin-top: 8px;
            transition: opacity .2s, transform .1s;
            box-shadow: 0 4px 20px rgba(124,58,237,.4);
        }
        .btn-register:hover { opacity: .92; transform: translateY(-1px); }

        .divider { display: flex; align-items: center; gap: 12px; margin: 24px 0; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,.1); }
        .divider span { color: rgba(255,255,255,.3); font-size: 0.8rem; }

        .login-link { text-align: center; color: rgba(255,255,255,.45); font-size: 0.9rem; }
        .login-link a { color: #a78bfa; font-weight: 600; text-decoration: none; }
        .login-link a:hover { text-decoration: underline; }

        .alert-custom {
            background: rgba(239,68,68,.15);
            border: 1px solid rgba(239,68,68,.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 12px 16px; font-size: 0.88rem;
            margin-bottom: 20px;
        }
        .alert-custom ul { margin: 6px 0 0 16px; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel, .right-panel { width: 100%; padding: 32px 24px; }
            .steps { display: none; }
            .brand-tagline { margin-bottom: 0; }
        }
    </style>
</head>
<body>

<!-- LEFT -->
<div class="left-panel">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="left-content">
        <div class="brand-icon"><i class="bi bi-bag-heart-fill"></i></div>
        <div class="brand-name">Online Shop</div>
        <p class="brand-tagline">Bergabung sekarang dan mulai pengalaman belanja yang lebih menyenangkan.</p>
        <div class="steps">
            <div class="step">
                <div class="step-num">1</div>
                <div class="step-text">
                    <h4>Buat Akun Gratis</h4>
                    <p>Isi form pendaftaran dengan data diri kamu.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-num">2</div>
                <div class="step-text">
                    <h4>Jelajahi Produk</h4>
                    <p>Temukan ribuan produk pilihan dengan harga terbaik.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-num">3</div>
                <div class="step-text">
                    <h4>Belanja & Nikmati</h4>
                    <p>Checkout mudah dan pesanan langsung diproses.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- RIGHT -->
<div class="right-panel">
    <div class="form-box">
        <h2>Buat akun baru ✨</h2>
        <p class="subtitle">Gratis, cepat, dan mudah. Mulai dalam hitungan detik.</p>

        <?php if (!empty($error)): ?>
        <div class="alert-custom">
            <strong><i class="bi bi-exclamation-circle-fill"></i> Ada yang perlu diperbaiki:</strong>
            <ul>
                <?php foreach ($error as $e): ?>
                    <li><?= htmlspecialchars($e); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <form method="POST">
            <label class="form-label">Nama Lengkap</label>
            <div class="input-wrap">
                <i class="bi bi-person icon-left"></i>
                <input type="text" name="nama" placeholder="John Doe" required
                       value="<?= isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>">
            </div>

            <label class="form-label">Email</label>
            <div class="input-wrap">
                <i class="bi bi-envelope icon-left"></i>
                <input type="email" name="email" placeholder="nama@email.com" required
                       value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock icon-left"></i>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <p class="hint">Minimal 8 karakter</p>

            <label class="form-label" style="margin-top:10px;">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="bi bi-lock-fill icon-left"></i>
                <input type="password" name="konfirmasi" placeholder="••••••••" required>
            </div>

            <button type="submit" name="register" class="btn-register">
                <i class="bi bi-person-plus"></i> Daftar Sekarang
            </button>
        </form>

        <div class="divider"><span>atau</span></div>
        <p class="login-link">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
