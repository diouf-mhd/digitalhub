<?php
require_once 'config.php';
require_once 'includes/db.php';

$ref = filter_input(INPUT_GET, 'ref', FILTER_SANITIZE_STRING) ?? '';
$order = null;

if (!empty($ref)) {
    $stmt = db()->prepare("SELECT o.*, p.title FROM orders o JOIN digital_products p ON o.product_id = p.id WHERE o.order_ref = ?");
    $stmt->execute([$ref]);
    $order = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement Confirmé - Digital Hub</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;">
        <div class="glass" style="max-width:500px;width:100%;padding:48px;border-radius:24px;text-align:center;">
            
            <div style="font-size:64px;margin-bottom:20px;animation:bounce 1s ease infinite alternate;">🎉</div>
            
            <h1 style="font-size:28px;font-weight:800;color:var(--text-primary);margin-bottom:12px;">
                Paiement confirmé !
            </h1>
            
            <?php if ($order): ?>
                <p style="color:var(--text-secondary);margin-bottom:8px;">
                    Merci <strong><?= htmlspecialchars($order['customer_name']) ?></strong> !
                </p>
                <p style="color:var(--text-secondary);margin-bottom:24px;">
                    Votre commande <strong style="color:var(--accent-1);"><?= htmlspecialchars($order['order_ref']) ?></strong> est confirmée.
                </p>
                <div class="glass" style="padding:16px;border-radius:12px;margin-bottom:24px;background:rgba(16,185,129,0.1);border-color:rgba(16,185,129,0.2);">
                    <p style="color:#10b981;font-size:14px;">
                        📧 Un email avec votre lien de téléchargement a été envoyé à<br>
                        <strong><?= htmlspecialchars($order['customer_email']) ?></strong>
                    </p>
                </div>
            <?php else: ?>
                <p style="color:var(--text-secondary);margin-bottom:24px;">
                    Votre paiement a été traité avec succès. Vérifiez votre email.
                </p>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>" class="btn-primary" style="display:inline-flex;">
                🏠 Retour à l'accueil
            </a>
        </div>
    </div>

    <script>
        const saved = localStorage.getItem('dh-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', saved);
    </script>
</body>
</html>