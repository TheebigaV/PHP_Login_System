<?php
require_once 'config.php';
redirectIfLoggedIn();
$errors = [];
$full_name = '';
$email = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    if ($full_name === '' || $email === '' || $username === '' || $password === '' || $confirm_password === '') {
        $errors[] = 'Please fill in all fields.';
    }

    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    if ($username !== '' && strlen($username) < 4) {
        $errors[] = 'Username must be at least 4 characters.';
    }

    if ($username !== '' && !preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors[] = 'Username may only contain letters, numbers, and underscores.';
    }

    if ($password !== '' && strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }

    if ($password !== '' && $confirm_password !== '' && $password !== $confirm_password) {
        $errors[] = 'Password and repeat password do not match.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $stmt->execute([$username, $email]);

        if ($stmt->fetch()) {
            $errors[] = 'That username or email is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (full_name, email, username, password) VALUES (?, ?, ?, ?)');
            $insert->execute([$full_name, $email, $username, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            overflow-x: hidden;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #F0FDF4;
            padding: 16px;
            color: #14532D;
        }

        .page-shell {
            width: min(100%, 850px);
            max-width: 850px;
        }

        .card {
            background: #ffffff;
            border-radius: 28px;
            padding: 24px 26px;
            box-shadow: 0 24px 68px rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(5, 150, 105, 0.18);
        }

        .brand-bar {
            text-align: center;
            margin-bottom: 24px;
        }

        .brand-bar h1 {
            font-size: 2.1rem;
            letter-spacing: -0.03em;
            color: #14532D;
            margin-bottom: 10px;
        }

        .brand-bar p {
            color: #14532D;
            opacity: 0.85;
            font-size: 0.98rem;
            line-height: 1.7;
        }

        .message {
            background: #ECFDF5;
            color: #14532D;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid rgba(16, 185, 129, 0.35);
            margin-bottom: 20px;
        }

        .message ul {
            list-style: none;
            padding-left: 0;
        }

        .message li {
            margin-bottom: 6px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #52556f;
            font-size: 0.95rem;
            font-weight: 700;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #D1FAE5;
            border-radius: 14px;
            font-size: 1rem;
            color: #14532D;
            background: #F0FDF4;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        input:focus {
            outline: none;
            border-color: #10B981;
            box-shadow: 0 14px 36px rgba(16, 185, 129, 0.16);
        }

        .input-wrapper {
            position: relative;
        }

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 1px solid rgba(5, 150, 105, 0.22);
            background: #ECFDF5;
            color: #14532D;
            cursor: pointer;
            border-radius: 12px;
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .password-toggle:hover {
            background: rgba(16, 185, 129, 0.16);
            border-color: rgba(5, 150, 105, 0.35);
        }

        .password-toggle svg {
            width: 22px;
            height: 22px;
        }

        .register-button {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            border-radius: 18px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            letter-spacing: 0.02em;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .register-button:hover {
            transform: translateY(-1px);
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            box-shadow: 0 18px 36px rgba(16, 185, 129, 0.22);
        }

        .login-link {
            text-align: center;
            margin-top: 18px;
            color: #14532D;
            font-size: 0.95rem;
        }

        .login-link a {
            color: #10B981;
            text-decoration: none;
            font-weight: 700;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 520px) {
            .card {
                padding: 30px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="card">
            <div class="brand-bar">
                <h1>Create account</h1>
                <p>Register your full name, email, username and password in one smooth flow.</p>
            </div>

            <?php if ($errors): ?>
                <div class="message">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" action="register.php">
                <div class="form-group">
                    <label for="full_name">Full name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="John Doe" value="<?php echo htmlspecialchars($full_name); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" value="<?php echo htmlspecialchars($username); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                        <button type="button" class="password-toggle" aria-label="Show password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Repeat password</label>
                    <div class="input-wrapper">
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Repeat your password" required>
                        <button type="button" class="password-toggle" aria-label="Show password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="register-button">Register</button>
            </form>

            <p class="login-link">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>

    <script>
        const eyeOpenIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
        const eyeClosedIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><path d="M9 9l6 6"></path><path d="M9.5 14.5a3 3 0 0 1 4.5-4.5"></path></svg>';

        document.querySelectorAll('.password-toggle').forEach((button) => {
            button.addEventListener('click', () => {
                const wrapper = button.closest('.input-wrapper');
                const input = wrapper.querySelector('input');
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.innerHTML = isPassword ? eyeClosedIcon : eyeOpenIcon;
                button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>
</html>
