<?php
// ============================================
// DIGITAL HUB - Connexion Base de Données
// VERSION CORRIGÉE
// ============================================

// Chargement sécurisé du config avec chemin absolu
if (!defined('DB_HOST')) {
    $configPath = dirname(__DIR__) . '/config.php';
    if (file_exists($configPath)) {
        require_once $configPath;
    } else {
        die('❌ Erreur critique : config.php introuvable. Chemin cherché : ' . $configPath);
    }
}

class Database {
    private static ?PDO $instance = null;

    public static function getInstance(): PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                http_response_code(500);
                die('❌ Connexion DB échouée : ' . $e->getMessage());
            }
        }
        return self::$instance;
    }
}

function db(): PDO {
    return Database::getInstance();
}