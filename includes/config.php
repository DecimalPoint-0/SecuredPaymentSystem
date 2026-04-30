<?php
// Configuration settings for Secured Payment System

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'secured_payment_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paystack API Configuration (Test Mode)
define('PAYSTACK_PUBLIC_KEY', 'pk_test_your_public_key');
define('PAYSTACK_SECRET_KEY', 'sk_test_0f5250fad4657fffea14ad4d8f127f3c5d71c8f1');

// Encryption Key (Must be 32 bytes for AES-256)
define('ENCRYPTION_KEY', '8f2e96a3b2c1d4e5f6a7b8c9d0e1f2a3'); 

// System Settings
define('SITE_NAME', 'Rehoboth Specialist Hospital');
define('BASE_URL', 'http://localhost/SecuredPaymentSystem');

// Security Settings
define('LOCKOUT_TIME', 15); // Minutes
define('MAX_LOGIN_ATTEMPTS', 5);

// Session security
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS
session_start();
?>
