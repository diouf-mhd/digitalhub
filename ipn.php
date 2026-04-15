<?php
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

// Validation des données
$productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$email = filter_var(trim($_POST['customer_email'] ?? ''), FILTER_VALIDATE_EMAIL);
$name = sanitize($_POST['customer_name'] ?? '');
$newsletter = isset($_POST['newsletter_optin']) ? 1 : 0;

if (!$productId || !$email || empty($name)) {
    echo json_encode(['success' => false, 'message' => 'Données invalides. Vérifiez vos informations.']);
    exit;
}

// Récupérer le produit
$stmt = db()->prepare("SELECT * FROM digital_products WHERE id = ? AND is_active = 1");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Produit introuvable ou indisponible.']);
    exit;
}

// Créer la commande en pending
$orderRef = generateOrderRef();
$stmt = db()->prepare("
    INSERT INTO orders (order_ref, product_id, customer_email, customer_name, amount, newsletter_optin) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([$orderRef, $productId, $email, $name, $product['price'], $newsletter]);
$orderId = db()->lastInsertId();

// Abonnement newsletter
if ($newsletter) {
    try {
        $stmt = db()->prepare("INSERT IGNORE INTO newsletter_subscribers (email, name) VALUES (?, ?)");
        $stmt->execute([$email, $name]);
    } catch(Exception $e) {}
}

// ============================================
// INTÉGRATION PAYTECH
// ============================================
$paytechData = [
    'item_name'    => $product['title'],
    'item_price'   => $product['price'],
    'currency'     => SITE_CURRENCY_CODE,
    'ref_command'  => $orderRef,
    'command_name' => 'Achat - ' . $product['title'],
    'env'          => PAYTECH_ENV,
    'ipn_url'      => BASE_URL . '/ipn.php',
    'success_url'  => BASE_URL . '/success.php?ref=' . $orderRef,
    'cancel_url'   => BASE_URL . '/?cancelled=1',
];

$ch = curl_init('https://paytech.sn/api/payment/request-payment');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode($paytechData),
    CURLOPT_HTTPHEADER     => [
        'API_KEY: ' . PAYTECH_API_KEY,
        'API_SECRET: ' . PAYTECH_API_SECRET,
        'Content-Type: application/json',
    ],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$paytechResponse = json_decode($response, true);

if ($httpCode === 200 && isset($paytechResponse['redirect_url'])) {
    echo json_encode([
        'success'      => true,
        'redirect_url' => $paytechResponse['redirect_url'],
        'order_ref'    => $orderRef
    ]);
} else {
    // En mode démo (XAMPP sans PayTech), simuler un succès
    if (PAYTECH_ENV === 'test' && PAYTECH_API_KEY === 'VOTRE_API_KEY_PAYTECH') {
        // Mode démo : simuler le paiement
        echo json_encode([
            'success'      => true,
            'redirect_url' => BASE_URL . '/demo_payment.php?ref=' . $orderRef,
            'order_ref'    => $orderRef,
            'demo'         => true
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Erreur de connexion au système de paiement. Réessayez.'
        ]);
    }
}