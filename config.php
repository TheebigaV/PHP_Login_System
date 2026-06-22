<?php
session_start();

$host = 'localhost';
$db   = 'login';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}

require_once __DIR__ . '/vendor/autoload.php';

// Gmail SMTP settings for PHPMailer
$smtpHost = 'smtp.gmail.com';
$smtpUsername = 'theebivicky03@gmail.com';
$smtpPassword = 'qppm xzzt cxmf losv';
$smtpSecure = 'tls';
$smtpPort = 587;
$mailFrom = 'theebivicky03@gmail.com';
$mailFromName = 'PHP Login System';

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: welcome.php');
        exit;
    }
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
