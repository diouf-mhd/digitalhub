<?php
define('BASEPATH', dirname(__DIR__));

require_once BASEPATH . '/config.php';
require_once BASEPATH . '/includes/db.php';
require_once BASEPATH . '/includes/auth.php';
requireLogin();
$success = $error = '';

// Ajouter des clés
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_keys'])) {
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
    $keysRaw   = trim($_POST['keys'] ?? '');
    
    if ($productId && !empty($keysRaw)) {
        $keys  = array_filter(array_map('trim', explode("\n", $keysRaw)));
        $added = 0;
        $stmt  = db()->prepare("INSERT IGNORE INTO license_keys (product_id, license_key) VALUES (?, ?)");
        
        foreach ($keys as $key) {
            if (!empty($key)) {
                $stmt->execute([$productId, $key]);
                $added++;
            }
        }
        $success = "$added clé(s) ajoutée(s) avec succès.";
    }
}

// Révoquer une clé
if (isset($_GET['revoke'])) {
    $keyId = filter_input(INPUT_GET, 'revoke', FILTER_VALIDATE_INT);
    if ($keyId) {
        db()->prepare("UPDATE license_keys SET status = 'revoked' WHERE id = ?")->execute([$keyId]);
        $success = 'Clé révoquée.';
    }
}

$products = db()->query("SELECT id, title, icon FROM digital_products WHERE is_active=1")->fetchAll();
$keys     = db()->query("
    SELECT k.*, p.title as product_title, p.icon,
           o.customer_email, o.order_ref
    FROM license_keys k
    JOIN digital_products p ON k.product_id = p.id
    LEFT JOIN orders o ON k.order_id = o.id
    ORDER BY k.created_at DESC
")->fetchAll();

// Stats clés
$availableKeys = db()->query("SELECT COUNT(*) FROM license_keys WHERE status='available'")->fetchColumn();
$soldKeys      = db()->query("SELECT COUNT(*) FROM license_keys WHERE status='sold'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clés de Licence - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { padding: 40px 20px; }
        .page-wrapper { max-width: 1100px; margin: 0 auto; }
        .page-grid { display: grid; grid-template-columns: 350px 1fr; gap: 24px; }
        .glass-card { border-radius: 20px; padding: 28px; }
        select, textarea { width:100%; padding:12px 16px; background:var(--bg-secondary); border:1px solid var(--border-color); border-radius:8px; color:var(--text-primary); font-size:14px; font-family:inherit; outline:none; }
        .success-msg { background:rgba(16,185,129,0.1); border:1px solid rgba(16,185,129,0.3); color:#10b981; padding:12px; border-radius:8px; margin-bottom:16px; font-size:13px; }
        .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:11px; font-weight:600; }
        .badge-available { background:rgba(16,185,129,0.15); color:#10b981; }
        .badge-sold      { background:rgba(99,102,241,0.15); color:#6366f1; }
        .badge-revoked   { background:rgba(239,68,68,0.15);  color:#ef4444; }
        th { padding:10px 14px; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; color:var(--text-muted); border-bottom:1px solid var(--border-color); background:var(--bg-secondary); text-align:left; }
        td { padding:12px 14px; font-size:13px; border-bottom:1px solid var(--border-color); }
        code { background:var(--bg-secondary); padding:3px 8px; border-radius:4px; font-size:12px; color:var(--accent-1); }
        @media(max-width:768px) { .page-grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
            <a href="index.php" style="color:var(--text-muted);text-decoration:none;font-size:13px;">← Dashboard</a>
            <h1 style="font-size:22px;font-weight:800;">🔑 Gestion des Licences</h1>
        </div>

        <!-- Stats -->
        <div style="display:flex;gap:16px;margin-bottom:24px;flex-wrap:wrap;">
            <div class="glass" style="padding:16px 24px;border-radius:12px;">
                <div style="font-size:22px;font-weight:800;color:#10b981;"><?= $availableKeys ?></div>
                <div style="font-size:12px;color:var(--text-muted);">Clés disponibles</div>
            </div>
            <div class="glass" style="padding:16px 24px;border-radius:12px;">
                <div style="font-size:22px;font-weight:800;color:var(--accent-1);"><?= $soldKeys ?></div>
                <div style="font-size:12px;color:var(--text-muted);">Clés vendues</div>
            </div>
        </div>

        <div class="page-grid">

            <!-- Formulaire -->
            <div class="glass-card glass">
                <h3 style="font-size:16px;font-weight:700;margin-bottom:20px;">➕ Ajouter des Clés</h3>
                
                <?php if ($success): ?>
                    <div class="success-msg">✅ <?= $success ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">Produit</label>
                        <select name="product_id" required>
                            <option value="">Sélectionner...</option>
                            <?php foreach ($products as $p): ?>
                                <option value="<?= $p['id'] ?>"><?= $p['icon'] ?> <?= htmlspecialchars($p['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-top:16px;">
                        <label style="font-size:13px;font-weight:600;display:block;margin-bottom:6px;">
                            Clés (une par ligne)
                        </label>
                        <textarea name="keys" rows="8" placeholder="KEY-XXXX-YYYY-ZZZZ&#10;KEY-AAAA-BBBB-CCCC&#10;..."></textarea>
                    </div>
                    <button type="submit" name="add_keys" class="btn-primary btn-full" style="margin-top:8px;">
                        ✅ Importer les clés
                    </button>
                </form>
            </div>

            <!-- Liste des clés -->
            <div class="glass" style="border-radius:20px;overflow:hidden;">
                <div style="padding:20px 24px;border-bottom:1px solid var(--border-color);">
                    <h3 style="font-size:16px;font-weight:700;">Toutes les Clés (<?= count($keys) ?>)</h3>
                </div>
                <div style="overflow-x:auto;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Clé</th>
                                <th>Statut</th>
                                <th>Acheteur</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($keys as $key): ?>
                            <tr>
                                <td><?= $key['icon'] ?> <?= htmlspecialchars(substr($key['product_title'],0,20)) ?>...</td>
                                <td><code><?= htmlspecialchars($key['license_key']) ?></code></td>
                                <td><span class="badge badge-<?= $key['status'] ?>"><?= ucfirst($key['status']) ?></span></td>
                                <td style="font-size:12px;color:var(--text-muted);">
                                    <?= $key['customer_email'] ? htmlspecialchars($key['customer_email']) : '—' ?>
                                </td>
                                <td>
                                    <?php if ($key['status'] !== 'revoked'): ?>
                                        <a href="?revoke=<?= $key['id'] ?>" 
                                           onclick="return confirm('Révoquer cette clé ?')"
                                           style="color:#ef4444;font-size:12px;text-decoration:none;">
                                            Révoquer
                                        </a>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:12px;">Révoquée</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const saved = localStorage.getItem('dh-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', saved);
    </script>
</body>
</html>