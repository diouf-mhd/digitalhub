
<?php
define('BASEPATH', dirname(__DIR__));

require_once BASEPATH . '/config.php';
require_once BASEPATH . '/includes/db.php';
require_once BASEPATH . '/includes/auth.php';
requireLogin();
// Stats
$totalRevenue  = db()->query("SELECT COALESCE(SUM(amount),0) FROM orders WHERE payment_status='completed'")->fetchColumn();
$totalOrders   = db()->query("SELECT COUNT(*) FROM orders WHERE payment_status='completed'")->fetchColumn();
$totalProducts = db()->query("SELECT COUNT(*) FROM digital_products WHERE is_active=1")->fetchColumn();
$totalSubs     = db()->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active=1")->fetchColumn();

// Dernières commandes
$recentOrders  = db()->query("
    SELECT o.*, p.title as product_title 
    FROM orders o 
    JOIN digital_products p ON o.product_id = p.id 
    ORDER BY o.created_at DESC 
    LIMIT 8
")->fetchAll();

// Top produits
$topProducts   = db()->query("
    SELECT p.title, p.category, p.icon, p.downloads, p.price,
           COUNT(o.id) as sales,
           SUM(CASE WHEN o.payment_status='completed' THEN o.amount ELSE 0 END) as revenue
    FROM digital_products p
    LEFT JOIN orders o ON p.id = o.product_id
    GROUP BY p.id
    ORDER BY sales DESC
    LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Digital Hub Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { padding-top: 0; }
        
        /* Admin Layout */
        .admin-wrapper { display: flex; min-height: 100vh; }

        .sidebar {
            width: 250px;
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            padding: 24px 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-logo {
            padding: 0 24px 24px;
            border-bottom: 1px solid var(--border-color);
            margin-bottom: 16px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
            border-left: 3px solid transparent;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: rgba(99,102,241,0.08);
            color: var(--accent-1);
            border-left-color: var(--accent-1);
        }

        .sidebar-nav a span:first-child { font-size: 18px; }

        .admin-main {
            margin-left: 250px;
            flex: 1;
            padding: 32px;
            min-height: 100vh;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .admin-header h1 { font-size: 24px; font-weight: 800; }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            padding: 24px;
            border-radius: var(--radius-xl);
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-card-icon {
            font-size: 28px;
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-primary);
        }

        .stat-card-label {
            font-size: 13px;
            color: var(--text-secondary);
            margin-top: 4px;
        }

        /* Tables */
        .admin-table-wrapper {
            border-radius: var(--radius-xl);
            overflow: hidden;
            margin-bottom: 32px;
        }

        .admin-table-header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
        }

        .admin-table-header h3 { font-size: 16px; font-weight: 700; }

        .table-responsive { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
            background: var(--bg-secondary);
        }

        td {
            padding: 14px 16px;
            font-size: 14px;
            color: var(--text-primary);
            border-bottom: 1px solid var(--border-color);
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(99,102,241,0.03); }

        .status-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-completed { background: rgba(16,185,129,0.15); color: #10b981; }
        .status-pending   { background: rgba(245,158,11,0.15); color: #f59e0b; }
        .status-failed    { background: rgba(239,68,68,0.15);  color: #ef4444; }

        @media(max-width:768px) {
            .sidebar { display: none; }
            .admin-main { margin-left: 0; padding: 16px; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
        }
        @media(max-width:480px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="admin-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="nav-logo">
                <span class="logo-icon">⚡</span>
                <span class="logo-text">Digital<span class="gradient-text">Hub</span></span>
            </div>
            <small style="color:var(--text-muted);font-size:11px;">Administration</small>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="active">
                <span>📊</span><span>Dashboard</span>
            </a>
            <a href="add_product.php">
                <span>➕</span><span>Ajouter Produit</span>
            </a>
            <a href="manage_keys.php">
                <span>🔑</span><span>Clés de Licence</span>
            </a>
            <a href="stats.php">
                <span>📈</span><span>Statistiques</span>
            </a>
            <a href="../" target="_blank">
                <span>🌐</span><span>Voir le Site</span>
            </a>
            <a href="logout.php" style="margin-top:auto;color:#ef4444;">
                <span>🚪</span><span>Déconnexion</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        
        <div class="admin-header">
            <div>
                <h1>Tableau de bord 📊</h1>
                <p style="color:var(--text-secondary);font-size:14px;">
                    Bienvenue, <?= htmlspecialchars($_SESSION['admin_user']) ?> 👋
                </p>
            </div>
            <div style="display:flex;gap:12px;align-items:center;">
                <button class="theme-toggle" onclick="ThemeManager.toggle()">
                    <span class="theme-icon">🌙</span>
                </button>
                <a href="add_product.php" class="btn-primary" style="font-size:14px;padding:10px 20px;">
                    ➕ Nouveau Produit
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card glass">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= number_format($totalRevenue, 0, ',', ' ') ?> FCFA</div>
                        <div class="stat-card-label">Revenus totaux</div>
                    </div>
                    <div class="stat-card-icon" style="background:rgba(99,102,241,0.15);">💰</div>
                </div>
            </div>
            <div class="stat-card glass">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= $totalOrders ?></div>
                        <div class="stat-card-label">Commandes payées</div>
                    </div>
                    <div class="stat-card-icon" style="background:rgba(16,185,129,0.15);">✅</div>
                </div>
            </div>
            <div class="stat-card glass">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= $totalProducts ?></div>
                        <div class="stat-card-label">Produits actifs</div>
                    </div>
                    <div class="stat-card-icon" style="background:rgba(139,92,246,0.15);">📦</div>
                </div>
            </div>
            <div class="stat-card glass">
                <div class="stat-card-header">
                    <div>
                        <div class="stat-card-value"><?= $totalSubs ?></div>
                        <div class="stat-card-label">Abonnés newsletter</div>
                    </div>
                    <div class="stat-card-icon" style="background:rgba(6,182,212,0.15);">📧</div>
                </div>
            </div>
        </div>

        <!-- Tables grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:32px;">
            
            <!-- Top Produits -->
            <div class="admin-table-wrapper glass">
                <div class="admin-table-header">
                    <h3>🏆 Top Produits</h3>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Ventes</th>
                                <th>Revenus</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $p): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span><?= $p['icon'] ?></span>
                                        <span style="font-size:13px;font-weight:500;"><?= htmlspecialchars(substr($p['title'],0,25)) ?>...</span>
                                    </div>
                                </td>
                                <td><strong><?= $p['sales'] ?></strong></td>
                                <td style="color:var(--accent-1);font-weight:600;"><?= number_format($p['revenue'],0,',',' ') ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Statistiques rapides -->
            <div class="admin-table-wrapper glass">
                <div class="admin-table-header">
                    <h3>⚡ Actions Rapides</h3>
                </div>
                <div style="padding:24px;display:flex;flex-direction:column;gap:12px;">
                    <a href="add_product.php" class="btn-primary" style="justify-content:center;">
                        ➕ Ajouter un produit
                    </a>
                    <a href="manage_keys.php" class="btn-secondary glass" style="justify-content:center;">
                        🔑 Gérer les clés
                    </a>
                    <a href="stats.php" class="btn-secondary glass" style="justify-content:center;">
                        📈 Voir les stats
                    </a>
                    <a href="subscribers.php" class="btn-secondary glass" style="justify-content:center;">
                        📧 Abonnés newsletter
                    </a>
                </div>
            </div>
        </div>

        <!-- Dernières Commandes -->
        <div class="admin-table-wrapper glass">
            <div class="admin-table-header">
                <h3>📋 Dernières Commandes</h3>
                <a href="orders.php" style="color:var(--accent-1);font-size:13px;text-decoration:none;">
                    Voir tout →
                </a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Réf</th>
                            <th>Produit</th>
                            <th>Client</th>
                            <th>Montant</th>
                            <th>Statut</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><code style="font-size:11px;color:var(--accent-1);"><?= $order['order_ref'] ?></code></td>
                            <td style="font-size:13px;"><?= htmlspecialchars(substr($order['product_title'],0,30)) ?>...</td>
                            <td>
                                <div style="font-size:13px;"><?= htmlspecialchars($order['customer_name']) ?></div>
                                <div style="font-size:11px;color:var(--text-muted);"><?= htmlspecialchars($order['customer_email']) ?></div>
                            </td>
                            <td style="font-weight:600;color:var(--accent-1);">
                                <?= number_format($order['amount'],0,',',' ') ?> FCFA
                            </td>
                            <td>
                                <span class="status-badge status-<?= $order['payment_status'] ?>">
                                    <?= ucfirst($order['payment_status']) ?>
                                </span>
                            </td>
                            <td style="font-size:12px;color:var(--text-muted);">
                                <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($recentOrders)): ?>
                        <tr><td colspan="6" style="text-align:center;color:var(--text-muted);padding:40px;">Aucune commande pour l'instant</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    const ThemeManager = {
        toggle() {
            const current = document.documentElement.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', next);
            localStorage.setItem('dh-theme', next);
            document.querySelector('.theme-icon').textContent = next === 'dark' ? '☀️' : '🌙';
        }
    };
    const saved = localStorage.getItem('dh-theme') || 'dark';
    document.documentElement.setAttribute('data-theme', saved);
    document.querySelector('.theme-icon').textContent = saved === 'dark' ? '☀️' : '🌙';
</script>
</body>
</html>