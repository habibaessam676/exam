<?php
// Include authentication utilities and database configuration
require_once "auth.php";
require_once "config.php";
ini_set('display_errors', 1); // Force errors to show
error_reporting(E_ALL);

// Start session for potential future use
startSession();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data and sanitize
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($full_name) || empty($email) || empty($password)) {
        echo "❌ Missing required fields.";
        exit();
    }

    // Validate email
    if (!validateEmail($email)) {
        echo "❌ Invalid email format.";
        exit();
    }

    // Validate password
    $passwordValidation = validatePassword($password);
    if (!$passwordValidation['valid']) {
        echo "❌ " . $passwordValidation['message'];
        exit();
    }

    // Use the registerUser function from auth.php
    $result = registerUser($full_name, $email, $password, $phone);

    if ($result['success']) {
        // Optionally set session after signup for auto-login
        $user = ['user_id' => $result['user_id'], 'full_name' => $full_name, 'email' => $email];
        setUserSession($user);

        echo "✅ " . $result['message'];
        // Optionally, redirect to a dashboard or orders page
        // header("Location: orders.html");
        // exit();
    } else {
        echo "❌ " . $result['message'];
    }
} else {
    echo "❌ No POST data received. Access this via form submission.";
}
?>