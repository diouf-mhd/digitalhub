<?php
require_once 'config.php';
require_once 'includes/db.php';

$token = filter_input(INPUT_GET, 'token', FILTER_SANITIZE_STRING) ?? '';

if (empty($token)) {
    die('Token invalide.');
}

// Récupérer commande + produit
$stmt = db()->prepare("
    SELECT o.*, p.title, p.file_path 
    FROM orders o 
    JOIN digital_products p ON o.product_id = p.id 
    WHERE o.download_token = ? AND o.payment_status = 'completed'
");
$stmt->execute([$token]);
$order = $stmt->fetch();

if (!$order) {
    http_response_code(404);
    die('Lien invalide ou paiement non confirmé.');
}

// Vérifier expiration
if (strtotime($order['token_expires_at']) < time()) {
    http_response_code(410);
    die('Ce lien a expiré. Contactez le support.');
}

// Vérifier limite de téléchargements
if ($order['download_count'] >= MAX_DOWNLOADS) {
    http_response_code(429);
    die('Limite de téléchargements atteinte. Contactez le support.');
}

// Chemin du fichier
$filePath = PRODUCTS_PATH . $order['file_path'];

if (!file_exists($filePath)) {
    http_response_code(404);
    die('Fichier introuvable. Contactez le support.');
}

// Incrémenter le compteur
$stmt = db()->prepare("UPDATE orders SET download_count = download_count + 1 WHERE id = ?");
$stmt->execute([$order['id']]);

// Envoyer le fichier
$fileName = basename($filePath);
$fileSize = filesize($filePath);
$mimeType = mime_content_type($filePath);

header('Content-Description: File Transfer');
header('Content-Type: ' . $mimeType);
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Content-Length: ' . $fileSize);
header('Cache-Control: no-cache, must-revalidate');
header('Pragma: no-cache');

ob_clean();
flush();
readfile($filePath);
exit;