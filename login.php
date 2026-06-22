<?php
require_once 'config.php';
redirectIfLoggedIn();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($loginInput === '' || $password === '') {
        $message = 'Please enter both username/email and password.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$loginInput, $loginInput]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: welcome.php');
            exit;
        } else {
            $message = 'Invalid username/email or password.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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

        .login-shell {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            width: 100%;
            max-width: 460px;
        }


        .card {
            position: relative;
            background: white;
            border-radius: 28px;
            overflow: hidden;
            padding: 36px 32px;
            box-shadow: 0 30px 90px rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(5, 150, 105, 0.12);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #10B981, #059669);
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand h2 {
            font-size: 1.5rem;
            color: #14532D;
            letter-spacing: 0.05em;
        }

        .brand span {
            display: block;
            margin-top: 8px;
            color: rgba(20, 83, 45, 0.85);
            font-size: 0.95rem;
        }

        .message {
            background-color: #ECFDF5;
            color: #14532D;
            padding: 14px 16px;
            border-radius: 16px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #BBF7D0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #14532D;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .input-field {
            position: relative;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 16px 48px 16px 16px;
            border: 1px solid #D1FAE5;
            border-radius: 16px;
            font-size: 1rem;
            color: #14532D;
            transition: border-color 0.25s ease, transform 0.25s ease;
            background: #F0FDF4;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #10B981;
            transform: translateY(-1px);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.12);
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: 1px solid rgba(5, 150, 105, 0.25);
            background: #ECFDF5;
            color: #14532D;
            cursor: pointer;
            border-radius: 12px;
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .toggle-password:hover {
            background: rgba(16, 185, 129, 0.14);
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
        }

        .forgot-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .forgot-link {
            color: #059669;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .login-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.25);
        }

        .register-link {
            text-align: center;
            margin-top: 18px;
            color: rgba(20, 83, 45, 0.85);
            font-size: 0.96rem;
        }

        .register-link a {
            color: #10B981;
            text-decoration: none;
            font-weight: 700;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 520px) {
            .card {
                padding: 28px 24px;
            }

            .hero-panel {
                padding: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <section class="card">
            <div class="brand">
                <h2>Login Portal</h2>
                <span>Modern sign-in experience</span>
            </div>

            <?php if ($message): ?>
                <div class="message"><?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <form method="post" action="login.php">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <div class="input-field">
                        <input type="text" id="username" name="username" placeholder="Enter your username or email" value="<?php echo htmlspecialchars($loginInput ?? ''); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-field">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" aria-label="Show password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="forgot-row">
                    <span></span>
                    <a href="forgot_password.php" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="login-button">Login</button>
            </form>

            <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
        </section>
    </div>

    <script>
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('#password');

        function createEyeIcon(isHidden) {
            return isHidden
                ? '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>'
                : '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a19.5 19.5 0 0 1 5.64-6.36"></path><path d="M1 1l22 22"></path><path d="M10.59 10.59a3 3 0 1 0 4.24 4.24"></path></svg>';
        }

        togglePassword.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePassword.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            togglePassword.innerHTML = createEyeIcon(isPassword);
        });
    </script>
</body>
</html>
