<?php
require "../config/session.php";
require "layout/header.php";
$msg = $_SESSION['flash_message'] ?? '';
$url = $_SESSION['flash_url'] ?? 'dashboard.php';
unset($_SESSION['flash_message'], $_SESSION['flash_url']);
require "layout/navbar.php";
?>
<div class="flash-redirect-wrap">
    <div class="flash-box">
        <div class="flash-icon"><i class="bi bi-check-circle-fill"></i></div>
        <p class="flash-msg"><?= htmlspecialchars($msg); ?></p>
        <a href="<?= htmlspecialchars($url); ?>" class="btn-flash">Lanjutkan</a>
    </div>
</div>
<script>
setTimeout(function(){ window.location.href = '<?= htmlspecialchars($url); ?>'; }, 1800);
</script>
<?php require "layout/footer.php"; ?>
