<?php
// ============================================
// DIGITAL HUB - Configuration Globale
// ============================================

// Empêcher l'accès direct
if (!defined('BASEPATH')) {
    define('BASEPATH', dirname(__FILE__));
}

// ============================================
// BASE DE DONNÉES
// ============================================
define('DB_HOST',    'localhost');
define('DB_NAME',    'digital_hub');
define('DB_USER',    'root');
define('DB_PASS',    '');           // Vide par défaut sur XAMPP
define('DB_CHARSET', 'utf8mb4');

// ============================================
// URLs
// ============================================
define('BASE_URL',      'http://localhost/digital-hub');
define('UPLOAD_PATH',   BASEPATH . '/uploads/');
define('PRODUCTS_PATH', BASEPATH . '/uploads/products/');
define('COVERS_PATH',   BASEPATH . '/uploads/covers/');

// ============================================
// SÉCURITÉ TÉLÉCHARGEMENT
// ============================================
define('TOKEN_EXPIRY_HOURS', 48);
define('MAX_DOWNLOADS',      3);

// ============================================
// EMAIL
// ============================================
define('SMTP_HOST',   'smtp.gmail.com');
define('SMTP_PORT',   587);
define('SMTP_USER',   'votre@gmail.com');
define('SMTP_PASS',   'votre_app_password');
define('FROM_EMAIL',  'noreply@digitalhub.sn');
define('FROM_NAME',   'Digital Hub');

// ============================================
// PAYTECH API
// ============================================
define('PAYTECH_API_KEY',    'VOTRE_API_KEY_PAYTECH');
define('PAYTECH_API_SECRET', 'VOTRE_SECRET_PAYTECH');
define('PAYTECH_ENV',        'test');

// ============================================
// APPLICATION
// ============================================
define('SITE_NAME',          'Digital Hub');
define('CURRENCY',           'FCFA');
define('SITE_CURRENCY_CODE', 'XOF');