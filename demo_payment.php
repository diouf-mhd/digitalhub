<?php
// ============================================
// PAGE DE PAIEMENT DEMO (Dev XAMPP)
// À supprimer en production !
// ============================================
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'includes/mailer.php';

$ref = filter_input(INPUT_GET, 'ref', FILTER_SANITIZE_STRING) ?? '';

if (empty($ref)) die('Référence manquante');

$stmt = db()->prepare("SELECT o.*, p.title, p.file_path, p.category FROM orders o JOIN digital_products p ON o.product_id = p.id WHERE o.order_ref = ?");
$stmt->execute([$ref]);
$order = $stmt->fetch();

if (!$order) die('Commande introuvable');

// Simuler confirmation paiement
if (isset($_GET['confirm']) && $_GET['confirm'] === 'yes') {
    $token   = generateToken();
    $expires = date('Y-m-d H:i:s', strtotime('+48 hours'));

    db()->prepare("UPDATE orders SET payment_status='completed', paid_at=NOW(), download_token=?, token_expires_at=? WHERE order_ref=?")
        ->execute([$token, $expires, $ref]);

    db()->prepare("UPDATE digital_products SET downloads=downloads+1 WHERE id=?")->execute([$order['product_id']]);

    $downloadUrl = BASE_URL . '/download.php?token=' . $token;
    Mailer::sendDownloadLink($order['customer_email'], $order['customer_name'], $order['title'], $downloadUrl);

    header('Location: ' . BASE_URL . '/success.php?ref=' . $ref);
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Paiement Demo - Digital Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;">
    <div class="glass" style="max-width:440px;width:100%;padding:40px;border-radius:24px;text-align:center;">
        
        <div style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);color:#f59e0b;padding:10px;border-radius:8px;margin-bottom:24px;font-size:12px;">
            🔧 MODE DÉVELOPPEMENT — Ne pas utiliser en production
        </div>

        <div style="font-size:48px;margin-bottom:16px;">💳</div>
        <h1 style="font-size:22px;font-weight:800;margin-bottom:8px;">Simulation Paiement</h1>
        
        <div class="glass" style="padding:16px;border-radius:12px;margin:20px 0;text-align:left;">
            <p style="font-size:13px;color:var(--text-secondary);margin-bottom:4px;">Commande</p>
            <p style="font-weight:700;color:var(--accent-1);"><?= htmlspecialchars($order['order_ref']) ?></p>
            <hr style="border:none;border-top:1px solid var(--border-color);margin:10px 0;">
            <p style="font-size:13px;color:var(--text-secondary);">Produit : <?= htmlspecialchars($order['title']) ?></p>
            <p style="font-size:13px;color:var(--text-secondary);">Client : <?= htmlspecialchars($order['customer_name']) ?></p>
            <p style="font-size:20px;font-weight:800;color:var(--accent-1);margin-top:8px;">
                <?= number_format($order['amount'], 0, ',', ' ') ?> FCFA
            </p>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;">
            <a href="?ref=<?= $ref ?>&confirm=yes" class="btn-primary btn-full">
                ✅ Simuler Paiement Réussi
            </a>
            <a href="?ref=<?= $ref ?>&confirm=cancel" class="btn-secondary glass btn-full">
                ❌ Annuler
            </a>
        </div>
    </div>

    <script>
        const saved = localStorage.getItem('dh-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', saved);
    </script>
</body>
</html>