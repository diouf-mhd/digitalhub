<?php
// Charger config si pas déjà fait
if (!defined('DB_HOST')) {
    require_once dirname(__DIR__) . '/config.php';
}

class Mailer {

    public static function sendDownloadLink(
        string $email,
        string $name,
        string $productTitle,
        string $downloadUrl,
        ?string $licenseKey = null
    ): bool {

        $subject = "🎉 Votre achat : $productTitle - Digital Hub";

        $licenseSection = '';
        if ($licenseKey) {
            $licenseSection = "
            <div style='background:#f0f4ff;border-left:4px solid #6366f1;
                        padding:15px;margin:20px 0;border-radius:6px;'>
                <strong>🔑 Votre clé d'activation :</strong><br>
                <code style='font-size:18px;color:#6366f1;letter-spacing:2px;'>
                    $licenseKey
                </code>
            </div>";
        }

        $body = "
        <!DOCTYPE html>
        <html>
        <head><meta charset='UTF-8'></head>
        <body style='font-family:Arial,sans-serif;background:#f9fafb;
                     margin:0;padding:20px;'>
            <div style='max-width:600px;margin:0 auto;background:#fff;
                        border-radius:12px;overflow:hidden;
                        box-shadow:0 4px 20px rgba(0,0,0,0.1);'>
                
                <div style='background:linear-gradient(135deg,#6366f1,#8b5cf6);
                            padding:30px;text-align:center;'>
                    <h1 style='color:#fff;margin:0;font-size:28px;'>
                        🚀 Digital Hub
                    </h1>
                    <p style='color:rgba(255,255,255,0.8);margin:5px 0 0;'>
                        Merci pour votre achat !
                    </p>
                </div>

                <div style='padding:30px;'>
                    <h2 style='color:#1f2937;'>
                        Bonjour " . htmlspecialchars($name) . " 👋
                    </h2>
                    <p style='color:#6b7280;'>
                        Votre paiement pour <strong>$productTitle</strong> 
                        a été confirmé avec succès.
                    </p>
                    
                    $licenseSection

                    <div style='text-align:center;margin:30px 0;'>
                        <a href='$downloadUrl' 
                           style='background:linear-gradient(135deg,#6366f1,#8b5cf6);
                                  color:#fff;padding:15px 35px;border-radius:50px;
                                  text-decoration:none;font-weight:bold;
                                  font-size:16px;display:inline-block;'>
                            ⬇️ Télécharger maintenant
                        </a>
                    </div>

                    <div style='background:#fef3c7;border-radius:8px;
                                padding:15px;margin-top:20px;'>
                        <p style='margin:0;color:#92400e;font-size:14px;'>
                            ⚠️ Ce lien est valable 
                            <strong>48 heures</strong> et limité à 
                            <strong>3 téléchargements</strong>.
                        </p>
                    </div>
                </div>

                <div style='background:#f9fafb;padding:20px;
                            text-align:center;
                            border-top:1px solid #e5e7eb;'>
                    <p style='color:#9ca3af;font-size:12px;margin:0;'>
                        Développé avec précision par 
                        <a href='https://moussadioufportfolio.kesug.com' 
                           style='color:#6366f1;'>Moussa Diouf</a>
                    </p>
                </div>
            </div>
        </body>
        </html>";

        $headers = implode("\r\n", [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . FROM_NAME . ' <' . FROM_EMAIL . '>',
            'Reply-To: ' . FROM_EMAIL,
            'X-Mailer: PHP/' . phpversion()
        ]);

        return mail($email, $subject, $body, $headers);
    }
}