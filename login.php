<?php
require "config/session.php";
require "config/koneksi.php";
require "functions/helper.php";
require "functions/auth.php";

if (!empty($_SESSION['login'])) {
    if ($_SESSION['role'] === 'admin') redirect("admin/dashboard.php");
    else redirect("user/dashboard.php");
}

$error = "";

if (isset($_POST['login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($email, $password)) {
        if ($_SESSION['role'] === 'admin') redirect("admin/dashboard.php");
        else redirect("user/dashboard.php");
    } else {
        $error = "Email atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Online Shop</title>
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
            overflow: hidden;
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

        /* Animated mesh blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(70px);
            opacity: 0.35;
            animation: drift 8s ease-in-out infinite alternate;
        }
        .blob-1 { width: 380px; height: 380px; background: #7c3aed; top: -80px; left: -80px; animation-delay: 0s; }
        .blob-2 { width: 280px; height: 280px; background: #2563eb; bottom: 60px; right: 40px; animation-delay: 2s; }
        .blob-3 { width: 200px; height: 200px; background: #db2777; top: 45%; left: 45%; animation-delay: 4s; }

        @keyframes drift {
            from { transform: translate(0, 0) scale(1); }
            to   { transform: translate(30px, -30px) scale(1.08); }
        }

        /* Grid overlay */
        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 48px 48px;
            z-index: 1;
        }

        .left-content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 48px;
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

        .brand-name {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            margin-bottom: 12px;
        }
        .brand-tagline {
            font-size: 1rem;
            color: rgba(255,255,255,.55);
            line-height: 1.6;
            max-width: 320px;
            margin: 0 auto 40px;
        }

        .feature-list { list-style: none; text-align: left; display: inline-block; }
        .feature-list li {
            color: rgba(255,255,255,.7);
            font-size: 0.9rem;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 14px;
        }
        .feature-list li i {
            width: 28px; height: 28px;
            background: rgba(124,58,237,.25);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: #a78bfa;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 48%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f0f1a;
            padding: 48px 40px;
        }

        .form-box { width: 100%; max-width: 400px; }

        .form-box h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }
        .form-box .subtitle {
            color: rgba(255,255,255,.45);
            font-size: 0.9rem;
            margin-bottom: 36px;
        }

        .form-label {
            color: rgba(255,255,255,.7);
            font-size: 0.82rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .input-wrap { position: relative; margin-bottom: 20px; }
        .input-wrap i {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,.3);
            font-size: 16px;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            padding: 13px 16px 13px 42px;
            color: #fff;
            font-size: 0.95rem;
            font-family: inherit;
            transition: border-color .2s, background .2s;
            outline: none;
        }
        .input-wrap input::placeholder { color: rgba(255,255,255,.25); }
        .input-wrap input:focus {
            border-color: #7c3aed;
            background: rgba(124,58,237,.1);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #7c3aed, #2563eb);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity .2s, transform .1s;
            box-shadow: 0 4px 20px rgba(124,58,237,.4);
        }
        .btn-login:hover { opacity: .92; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 24px 0;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1;
            height: 1px; background: rgba(255,255,255,.1);
        }
        .divider span { color: rgba(255,255,255,.3); font-size: 0.8rem; }

        .register-link {
            text-align: center;
            color: rgba(255,255,255,.45);
            font-size: 0.9rem;
        }
        .register-link a {
            color: #a78bfa;
            font-weight: 600;
            text-decoration: none;
        }
        .register-link a:hover { text-decoration: underline; }

        .alert-custom {
            background: rgba(239,68,68,.15);
            border: 1px solid rgba(239,68,68,.3);
            border-radius: 10px;
            color: #fca5a5;
            padding: 12px 16px;
            font-size: 0.88rem;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Mobile */
        @media (max-width: 768px) {
            body { flex-direction: column; overflow: auto; }
            .left-panel { width: 100%; padding: 40px 24px; min-height: auto; }
            .right-panel { width: 100%; padding: 32px 24px; }
            .feature-list { display: none; }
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
        <p class="brand-tagline">Platform belanja modern yang mudah, cepat, dan aman untuk semua kebutuhan kamu.</p>
        <ul class="feature-list">
            <li><i class="bi bi-box-seam"></i> Ribuan produk pilihan terbaik</li>
            <li><i class="bi bi-shield-check"></i> Transaksi aman & terpercaya</li>
            <li><i class="bi bi-lightning-charge"></i> Proses cepat & mudah</li>
            <li><i class="bi bi-headset"></i> Admin siap membantu 24/7</li>
        </ul>
    </div>
</div>

<!-- RIGHT -->
<div class="right-panel">
    <div class="form-box">
        <h2>Selamat datang 👋</h2>
        <p class="subtitle">Masuk ke akunmu untuk melanjutkan.</p>

        <?php if ($error): ?>
        <div class="alert-custom">
            <i class="bi bi-exclamation-circle-fill"></i> <?= htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div>
                <label class="form-label">Email</label>
                <div class="input-wrap">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="nama@email.com" required
                           value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
            </div>
            <div>
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" name="login" class="btn-login">Masuk Sekarang</button>
        </form>

        <div class="divider"><span>atau</span></div>
        <p class="register-link">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
