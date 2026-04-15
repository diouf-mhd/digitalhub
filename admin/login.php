<?php
define('BASEPATH', dirname(__DIR__));
require_once BASEPATH . '/config.php';
require_once BASEPATH . '/includes/db.php';
require_once BASEPATH . '/includes/auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = db()->prepare("SELECT * FROM admins WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            $_SESSION['admin_id']   = $admin['id'];
            $_SESSION['admin_user'] = $admin['username'];
            db()->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")
                ->execute([$admin['id']]);
            header('Location: index.php');
            exit;
        }
        $error = 'Nom d\'utilisateur ou mot de passe incorrect.';
    } else {
        $error = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - Digital Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Reset complet isolé pour cette page */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #faf5ff 0%, #f0e6ff 50%, #fce7f3 100%);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Décorations background */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(124,58,237,0.12) 0%, transparent 70%);
            top: -150px;
            right: -100px;
            border-radius: 50%;
            pointer-events: none;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(236,72,153,0.1) 0%, transparent 70%);
            bottom: -100px;
            left: -100px;
            border-radius: 50%;
            pointer-events: none;
        }

        /* Carte Login */
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 44px 40px;
            box-shadow: 0 20px 60px rgba(124, 58, 237, 0.15),
                        0 4px 16px rgba(0, 0, 0, 0.06);
            border: 1px solid rgba(124, 58, 237, 0.1);
            position: relative;
            overflow: hidden;
        }

        /* Barre top colorée */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(135deg, #7c3aed, #a855f7, #ec4899);
        }

        /* Header */
        .login-header {
            text-align: center;
            margin-bottom: 36px;
        }

        .login-logo {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 18px;
            box-shadow: 0 8px 24px rgba(124, 58, 237, 0.35);
        }

        .login-title {
            font-size: 24px;
            font-weight: 800;
            color: #1a0a2e;
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .login-subtitle {
            font-size: 14px;
            color: #8b7fa8;
        }

        /* Alerte erreur */
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            font-weight: 500;
        }

        /* Groupes de formulaire */
        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1a0a2e;
            margin-bottom: 8px;
        }

        /* ✅ INPUT - Styles explicites et complets */
        .form-input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 0 16px;
            font-size: 15px;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-weight: 400;
            color: #1a0a2e;
            background-color: #f8f5ff;
            border: 2px solid #e9e3f8;
            border-radius: 12px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            -webkit-appearance: none;
            appearance: none;
            cursor: text;
        }

        .form-input::placeholder {
            color: #b8add9;
            font-size: 14px;
        }

        .form-input:hover {
            border-color: #c4b5fd;
            background-color: #faf8ff;
        }

        .form-input:focus {
            border-color: #7c3aed;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
        }

        /* Champ mot de passe avec toggle */
        .input-password-wrap {
            position: relative;
        }

        .input-password-wrap .form-input {
            padding-right: 50px;
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 18px;
            color: #8b7fa8;
            padding: 0;
            line-height: 1;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #7c3aed;
        }

        /* Ligne Remember */
        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .checkbox-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        /* ✅ CHECKBOX explicite */
        .checkbox-wrap input[type="checkbox"] {
            width: 18px;
            height: 18px;
            border: 2px solid #c4b5fd;
            border-radius: 5px;
            cursor: pointer;
            accent-color: #7c3aed;
            -webkit-appearance: auto;
            appearance: auto;
        }

        .checkbox-wrap span {
            font-size: 13px;
            color: #4a3f6b;
            font-weight: 500;
        }

        .forgot-link {
            font-size: 13px;
            color: #7c3aed;
            text-decoration: none;
            font-weight: 500;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Bouton Submit */
        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 52px;
            background: linear-gradient(135deg, #7c3aed, #a855f7);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 6px 20px rgba(124, 58, 237, 0.35);
            letter-spacing: 0.2px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(124, 58, 237, 0.45);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        /* Loading spinner */
        .spinner {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: #ede9f8;
        }

        .divider span {
            font-size: 12px;
            color: #b8add9;
            white-space: nowrap;
        }

        /* Retour site */
        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #8b7fa8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            padding: 12px;
            border-radius: 10px;
            transition: all 0.2s;
            background: #f8f5ff;
            border: 1px solid #ede9f8;
        }

        .back-link:hover {
            color: #7c3aed;
            background: #f0e8ff;
            border-color: #c4b5fd;
        }

        /* Infos de demo */
        .demo-info {
            margin-top: 20px;
            background: #fefce8;
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 14px 16px;
            text-align: center;
        }

        .demo-info p {
            font-size: 12px;
            color: #92400e;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .demo-credentials {
            display: flex;
            justify-content: center;
            gap: 16px;
        }

        .cred-item {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            color: #78350f;
        }

        .cred-label {
            font-weight: 600;
        }

        .cred-value {
            background: #fef3c7;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 13px;
            font-weight: 700;
            border: 1px solid #fde68a;
            cursor: pointer;
            transition: background 0.2s;
        }

        .cred-value:hover {
            background: #fde68a;
        }

        /* Footer */
        .login-footer {
            text-align: center;
            margin-top: 20px;
        }

        .login-footer p {
            font-size: 12px;
            color: #b8add9;
        }

        .login-footer a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-card">

        <!-- Header -->
        <div class="login-header">
            <div class="login-logo">🔐</div>
            <h1 class="login-title">Administration</h1>
            <p class="login-subtitle">Connectez-vous à votre tableau de bord</p>
        </div>

        <!-- Erreur -->
        <?php if (!empty($error)): ?>
            <div class="alert-error">
                <span>❌</span>
                <span><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>

        <!-- Formulaire -->
        <form method="POST" action="" id="loginForm" autocomplete="on">

            <!-- Username -->
            <div class="form-group">
                <label class="form-label" for="username">
                    👤 Nom d'utilisateur
                </label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    class="form-input"
                    placeholder="Entrez votre identifiant"
                    value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <!-- Password -->
            <div class="form-group">
                <label class="form-label" for="password">
                    🔑 Mot de passe
                </label>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePwd"
                        title="Afficher/Masquer"
                        tabindex="-1"
                    >👁️</button>
                </div>
            </div>

            <!-- Remember + Forgot -->
            <div class="form-row">
                <label class="checkbox-wrap">
                    <input type="checkbox" name="remember" id="remember">
                    <span>Se souvenir de moi</span>
                </label>
                <a href="#" class="forgot-link">Mot de passe oublié ?</a>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn-submit" id="submitBtn">
                <span id="btnText">Se connecter</span>
                <span>→</span>
            </button>

        </form>

        <!-- Divider -->
        <div class="divider">
            <div class="divider-line"></div>
            <span>ou</span>
            <div class="divider-line"></div>
        </div>

        <!-- Retour -->
        <a href="../" class="back-link">
            ← Retour au site Digital Hub
        </a>

        <!-- Info Demo -->
        <div class="demo-info">
            <p>🔧 Identifiants par défaut (à changer !)</p>
            <div class="demo-credentials">
                <div class="cred-item">
                    <span class="cred-label">Login :</span>
                    <span class="cred-value" onclick="fillLogin()" title="Cliquer pour remplir">admin</span>
                </div>
                <div class="cred-item">
                    <span class="cred-label">Pass :</span>
                    <span class="cred-value" onclick="fillPassword()" title="Cliquer pour remplir">password</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <div class="login-footer">
        <p>
            Développé par
            <a href="https://moussadioufportfolio.kesug.com" target="_blank">
                Moussa Diouf
            </a>
        </p>
    </div>
</div>

<script>
    // ✅ Toggle visibilité mot de passe
    document.getElementById('togglePwd').addEventListener('click', function () {
        const pwd = document.getElementById('password');
        const isHidden = pwd.type === 'password';
        pwd.type = isHidden ? 'text' : 'password';
        this.textContent = isHidden ? '🙈' : '👁️';
    });

    // ✅ Remplir automatiquement depuis les badges demo
    function fillLogin() {
        document.getElementById('username').value = 'admin';
        document.getElementById('username').focus();
    }

    function fillPassword() {
        document.getElementById('password').value = 'password';
    }

    // ✅ Animation bouton au submit
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn     = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');

        btn.disabled    = true;
        btnText.textContent = 'Connexion...';

        const spinner = document.createElement('div');
        spinner.className = 'spinner';
        btn.insertBefore(spinner, btn.querySelector('span:last-child'));
        btn.removeChild(btn.querySelector('span:last-child'));
    });

    // ✅ Raccourci clavier : Enter = submit
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            const form = document.getElementById('loginForm');
            if (document.activeElement.tagName !== 'BUTTON') {
                form.requestSubmit();
            }
        }
    });
</script>

</body>
</html>