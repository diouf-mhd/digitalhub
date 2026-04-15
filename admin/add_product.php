<?php
define('BASEPATH', dirname(__DIR__));

require_once BASEPATH . '/config.php';
require_once BASEPATH . '/includes/db.php';
require_once BASEPATH . '/includes/auth.php';
requireLogin();

// ... reste du code identique

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = sanitize($_POST['title'] ?? '');
    $description   = sanitize($_POST['description'] ?? '');
    $price         = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_INT);
    $originalPrice = filter_input(INPUT_POST, 'original_price', FILTER_VALIDATE_INT) ?: null;
    $category      = sanitize($_POST['category'] ?? 'E-book');
    $icon          = sanitize($_POST['icon'] ?? '📄');

    if (empty($title) || !$price) {
        $error = 'Titre et prix sont obligatoires.';
    } else {
        // Upload fichier produit
        $filePath = '';
        if (isset($_FILES['product_file']) && $_FILES['product_file']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['pdf', 'zip', 'rar', 'txt', 'exe', 'dmg'];
            $ext     = strtolower(pathinfo($_FILES['product_file']['name'], PATHINFO_EXTENSION));
            
            if (!in_array($ext, $allowed)) {
                $error = 'Type de fichier non autorisé.';
            } else {
                $fileName = uniqid('prod_') . '.' . $ext;
                $dest     = PRODUCTS_PATH . $fileName;
                
                if (move_uploaded_file($_FILES['product_file']['tmp_name'], $dest)) {
                    $filePath = $fileName;
                } else {
                    $error = 'Erreur lors de l\'upload du fichier.';
                }
            }
        } else {
            $error = 'Le fichier produit est obligatoire.';
        }

        // Upload cover image
        $coverPath = 'default.png';
        if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
            $allowedImg = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            $ext        = strtolower(pathinfo($_FILES['cover_image']['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowedImg)) {
                $coverName = uniqid('cover_') . '.' . $ext;
                $dest      = COVERS_PATH . $coverName;
                if (move_uploaded_file($_FILES['cover_image']['tmp_name'], $dest)) {
                    $coverPath = $coverName;
                }
            }
        }

        if (empty($error) && !empty($filePath)) {
            $stmt = db()->prepare("
                INSERT INTO digital_products (title, description, price, original_price, file_path, cover_image, category, icon)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$title, $description, $price, $originalPrice, $filePath, $coverPath, $category, $icon]);
            $success = 'Produit "' . $title . '" ajouté avec succès !';
        }
    }
}

$categories = ['E-book', 'Software', 'Design', 'Licence', 'Template', 'Cours'];
$icons      = ['📄', '⚙️', '🎨', '🔑', '📋', '🎓', '🚀', '💡', '🛠️', '📊'];
?>
<!DOCTYPE html>
<html lang="fr" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter Produit - Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { min-height: 100vh; padding: 40px 20px; }
        .page-wrapper { max-width: 700px; margin: 0 auto; }
        .form-card { border-radius: 24px; padding: 40px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-section { margin-bottom: 28px; }
        .form-section h3 { font-size: 14px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--text-muted); margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid var(--border-color); }
        .icon-grid { display: flex; gap: 8px; flex-wrap: wrap; }
        .icon-btn { font-size: 24px; padding: 8px; border: 2px solid var(--border-color); border-radius: 8px; cursor: pointer; background: none; transition: var(--transition); }
        .icon-btn.selected { border-color: var(--accent-1); background: rgba(99,102,241,0.1); }
        .success-msg { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.3); color: #10b981; padding: 14px; border-radius: 10px; margin-bottom: 20px; }
        .error-msg { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #ef4444; padding: 14px; border-radius: 10px; margin-bottom: 20px; }
        select { width: 100%; padding: 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-primary); font-size: 14px; font-family: inherit; outline: none; }
        textarea { width: 100%; padding: 12px 16px; background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; color: var(--text-primary); font-size: 14px; font-family: inherit; resize: vertical; outline: none; }
        input[type="file"] { width: 100%; padding: 12px; background: var(--bg-secondary); border: 2px dashed var(--border-color); border-radius: 8px; color: var(--text-secondary); font-size: 14px; cursor: pointer; }
        input[type="file"]:hover { border-color: var(--accent-1); }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
            <div>
                <a href="index.php" style="color:var(--text-muted);text-decoration:none;font-size:13px;">← Dashboard</a>
                <h1 style="font-size:22px;font-weight:800;margin-top:4px;">Ajouter un Produit ➕</h1>
            </div>
            <button onclick="toggleTheme()" class="theme-toggle"><span class="theme-icon">🌙</span></button>
        </div>

        <div class="form-card glass">
            <?php if ($success): ?>
                <div class="success-msg">✅ <?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="error-msg">❌ <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                
                <!-- Infos Produit -->
                <div class="form-section">
                    <h3>📦 Informations du Produit</h3>
                    
                    <div class="form-group">
                        <label>Titre du produit *</label>
                        <input type="text" name="title" placeholder="Ex: Guide Ultime du Marketing Digital" required>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" placeholder="Décrivez votre produit en détail..."></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Prix (FCFA) *</label>
                            <input type="number" name="price" placeholder="4900" min="100" required>
                        </div>
                        <div class="form-group">
                            <label>Prix barré (optionnel)</label>
                            <input type="number" name="original_price" placeholder="9900" min="0">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Catégorie *</label>
                            <select name="category">
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat ?>"><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Icône affiché</label>
                            <input type="hidden" name="icon" id="selectedIcon" value="📄">
                            <div class="icon-grid">
                                <?php foreach ($icons as $i => $icon): ?>
                                    <button type="button" class="icon-btn <?= $i === 0 ? 'selected' : '' ?>" 
                                            onclick="selectIcon(this, '<?= $icon ?>')"><?= $icon ?></button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Upload Fichiers -->
                <div class="form-section">
                    <h3>📁 Fichiers</h3>
                    
                    <div class="form-group">
                        <label>Fichier Produit * (PDF, ZIP, RAR, TXT, EXE)</label>
                        <input type="file" name="product_file" accept=".pdf,.zip,.rar,.txt,.exe,.dmg" required>
                    </div>

                    <div class="form-group">
                        <label>Image de couverture (JPG, PNG, WebP)</label>
                        <input type="file" name="cover_image" accept="image/*">
                    </div>
                </div>

                <button type="submit" class="btn-primary btn-full">
                    ✅ Publier le produit
                </button>
            </form>
        </div>
    </div>

    <script>
        function selectIcon(btn, icon) {
            document.querySelectorAll('.icon-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
            document.getElementById('selectedIcon').value = icon;
        }
        function toggleTheme() {
            const c = document.documentElement.getAttribute('data-theme');
            const n = c === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', n);
            localStorage.setItem('dh-theme', n);
            document.querySelector('.theme-icon').textContent = n === 'dark' ? '☀️' : '🌙';
        }
        const saved = localStorage.getItem('dh-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', saved);
        document.querySelector('.theme-icon').textContent = saved === 'dark' ? '☀️' : '🌙';
    </script>
</body>
</html>