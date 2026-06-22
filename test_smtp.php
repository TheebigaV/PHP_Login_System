<?php
require_once 'config.php';

echo "<h2>Testing Gmail SMTP Connection</h2>";
echo "<pre>";

$mail = new PHPMailer\PHPMailer\PHPMailer(false);
$mail->SMTPDebug = 4;

try {
    $mail->isSMTP();
    $mail->Host = $GLOBALS['smtpHost'];
    $mail->SMTPAuth = true;
    $mail->Username = $GLOBALS['smtpUsername'];
    $mail->Password = $GLOBALS['smtpPassword'];
    $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $GLOBALS['smtpPort'];

    echo "Attempting SMTP connection...\n";
    if (!$mail->smtpConnect()) {
        echo "SMTP connection failed!\n";
    } else {
        echo "SMTP connection successful!\n";
        $mail->smtpClose();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

echo "</pre>";
?>
