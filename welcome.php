<?php
require_once 'config.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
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
            position: relative;
            background: #ffffff;
            border-radius: 28px;
            padding: 42px 38px;
            box-shadow: 0 30px 80px rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(5, 150, 105, 0.14);
            width: 100%;
            max-width: 520px;
            text-align: center;
        }

        .greeting {
            display: inline-flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .greeting-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            display: grid;
            place-items: center;
            color: white;
            font-size: 1.6rem;
            box-shadow: 0 18px 40px rgba(16, 185, 129, 0.18);
        }

        h1 {
            font-size: 2.4rem;
            color: #14532D;
        }

        .welcome-message {
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            border-radius: 22px;
            padding: 24px;
            margin-bottom: 28px;
            text-align: left;
        }

        .welcome-message p {
            margin-bottom: 12px;
            color: rgba(20, 83, 45, 0.9);
            line-height: 1.7;
        }

        .username {
            color: #059669;
            font-weight: 700;
        }

        .description {
            color: rgba(20, 83, 45, 0.85);
            margin-bottom: 32px;
            font-size: 1rem;
            line-height: 1.75;
        }

        .logout-btn {
            padding: 16px 34px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(16, 185, 129, 0.25);
        }

        @media (max-width: 520px) {
            .card {
                padding: 30px 24px;
            }

            .greeting {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
            <div class="greeting">
                <div class="greeting-icon">👋</div>
                <div>
                    <h1>Welcome back!</h1>
                </div>
            </div>

            <div class="welcome-message">
                <p><strong>Hello, <span class="username"><?php echo htmlspecialchars($_SESSION['username']); ?></span></strong></p>
                <p>You're now logged in and can safely access your protected pages.</p>
            </div>

            <p class="description">Thanks for using this secure login system. Click below to log out and end your session.</p>

            <form method="get" action="logout.php">
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </body>
