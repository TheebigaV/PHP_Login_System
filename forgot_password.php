<?php
require_once 'config.php';
redirectIfLoggedIn();

$message = '';
$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(24));
            $expiresAt = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $update = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires_at = ? WHERE id = ?');
            $update->execute([$token, $expiresAt, $user['id']]);

            $resetLink = sprintf('%s/reset_password.php?token=%s', getBaseUrl(), urlencode($token));

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
                // SMTP settings
                $mail->isSMTP();
                $mail->Host = $GLOBALS['smtpHost'];
                $mail->SMTPAuth = true;
                $mail->Username = $GLOBALS['smtpUsername'];
                $mail->Password = $GLOBALS['smtpPassword'];
                $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = $GLOBALS['smtpPort'];

                $mail->setFrom($GLOBALS['mailFrom'], $GLOBALS['mailFromName']);
                $mail->addAddress($email, $user['username']);
                $mail->Subject = 'Password reset request';
                $mail->isHTML(true);
                $mail->Body = sprintf(
                    '<p>Hello %s,</p><p>Click the button below to reset your password:</p><p><a href="%s" style="display:inline-block;padding:12px 20px;background:#10B981;color:#ffffff;border-radius:10px;text-decoration:none;">Reset password</a></p><p>If you did not request this, ignore this email.</p>',
                    htmlspecialchars($user['username'], ENT_QUOTES),
                    htmlspecialchars($resetLink, ENT_QUOTES)
                );

                $mail->send();
                $message = 'A password reset email has been sent if that email exists in our system. Check your inbox or spam folder.';
            } catch (Exception $e) {
                $message = 'Unable to send reset email right now: ' . $e->getMessage();
            }
        } else {
            $message = 'A password reset email has been sent if that email exists in our system. Check your inbox or spam folder.';
        }
    }
}

function getBaseUrl() {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    return $scheme . '://' . $host . $path;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F0FDF4;
            padding: 20px;
            color: #14532D;
        }

        .card {
            background: #ffffff;
            border-radius: 28px;
            padding: 42px 38px;
            box-shadow: 0 30px 80px rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(5, 150, 105, 0.16);
            width: 100%;
            max-width: 520px;
            text-align: center;
        }

        h1 {
            font-size: 2.4rem;
            color: #14532D;
            margin-bottom: 16px;
        }

        p {
            color: rgba(20, 83, 45, 0.9);
            line-height: 1.8;
            margin-bottom: 28px;
            font-size: 1rem;
        }

        .note {
            background: #ECFDF5;
            border: 1px solid #BBF7D0;
            border-radius: 20px;
            padding: 22px;
            color: #14532D;
            margin-bottom: 28px;
        }

        .back-link,
        .submit-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border-radius: 16px;
            text-decoration: none;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .button-row {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .back-link:hover,
        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.25);
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #52556f;
            font-size: 0.95rem;
            font-weight: 700;
        }

        input[type="email"] {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid #D1FAE5;
            border-radius: 16px;
            font-size: 1rem;
            color: #14532D;
            background: #F0FDF4;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        input[type="email"]:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 14px 36px rgba(16, 185, 129, 0.12);
        }

        .error-list {
            margin-bottom: 24px;
            padding-left: 18px;
            color: #944000;
        }

        .error-list li {
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Forgot Password</h1>
        <p>If you forgot your password, enter the email address you registered with below.</p>
        <p style="color:#5d6274; margin-bottom:20px;">Enter your registered email to receive a password reset link via Gmail SMTP.</p>

        <?php if ($errors): ?>
            <ul class="note error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="note"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" action="forgot_password.php">
            <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="button-row">
                <button type="submit" class="submit-button">Send reset request</button>
                <a href="login.php" class="back-link">Back to Login</a>
            </div>
        </form>
    </div>
</body>
</html>
