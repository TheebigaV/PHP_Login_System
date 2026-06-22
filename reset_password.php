<?php
require_once 'config.php';

$message = '';
$errors = [];
$token = trim($_GET['token'] ?? '');

if ($token === '') {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, email, reset_expires_at FROM users WHERE reset_token = ?');
$stmt->execute([$token]);
$user = $stmt->fetch();

if (!$user || strtotime($user['reset_expires_at']) < time()) {
    $message = 'This password reset link is invalid or has expired.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($password === '' || $confirm_password === '') {
        $errors[] = 'Please enter both password fields.';
    } elseif (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    } elseif ($password !== $confirm_password) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?');
        $update->execute([$hash, $user['id']]);
        header('Location: login.php?reset=success');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
            background: white;
            border-radius: 28px;
            padding: 40px 36px;
            box-shadow: 0 30px 80px rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(5, 150, 105, 0.14);
            width: 100%;
            max-width: 520px;
        }

        h1 {
            font-size: 2rem;
            color: #14532D;
            margin-bottom: 12px;
        }

        p {
            color: rgba(20, 83, 45, 0.9);
            margin-bottom: 28px;
            line-height: 1.7;
        }

        .message,
        .error-list {
            margin-bottom: 22px;
            padding: 16px 18px;
            border-radius: 16px;
        }

        .message {
            background: #ECFDF5;
            color: #14532D;
            border: 1px solid #BBF7D0;
        }

        .error-list {
            background: #fff5f5;
            color: #8f1d22;
            border: 1px solid #f5c2c7;
            list-style: none;
        }

        .error-list li {
            margin-bottom: 8px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #52556f;
            font-size: 0.95rem;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 16px 18px;
            border: 1px solid #D1FAE5;
            border-radius: 16px;
            background: #F0FDF4;
            font-size: 1rem;
            color: #14532D;
        }

        input:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 14px 36px rgba(16, 185, 129, 0.12);
        }

        .submit-button {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 18px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .submit-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.24);
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Reset Password</h1>
        <p>Choose a new password for your account. The link will expire after one hour.</p>

        <?php if ($message): ?>
            <div class="message"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <?php if ($user && strtotime($user['reset_expires_at']) >= time()): ?>
            <form method="post" action="reset_password.php?token=<?php echo urlencode($token); ?>">
                <div class="form-group">
                    <label for="password">New password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="submit-button">Reset password</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
