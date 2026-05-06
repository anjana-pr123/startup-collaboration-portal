```php
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';

class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody): bool
    {
        $mail = new PHPMailer(true);

        try {
            // ✅ SMTP SETTINGS (Gmail example)
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;

            // 🔥 Put your email + app password here
            $mail->Username   = 'group3projectfinal@gmail.com';
            $mail->Password   = 'crtnktmcdreukool';

            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // ✅ FIX: Proper UTF-8 support for emojis
            $mail->CharSet = 'UTF-8';
            $mail->Encoding = 'base64';

            // Sender
            $mail->setFrom('group3projectfinal@gmail.com', 'Student Project Portal');

            // Recipient
            $mail->addAddress($to);

            // Content
            $mail->isHTML(true);
            $mail->Subject = mb_encode_mimeheader($subject, "UTF-8"); // ✅ encode subject
            $mail->Body    = $htmlBody;

            // Optional plain text fallback
            $mail->AltBody = strip_tags($htmlBody);

            $mail->send();
            return true;

        } catch (Exception $e) {
            // Log error (important)
            error_log("Mailer Error: " . $mail->ErrorInfo);
            return false;
        }
    }
}