<?php
session_start();

// SECURITY AUDIT: Restrict backend execution exclusively to validated administrators
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../config.php'; // Ensure database interface matches core setup

$action = $_GET['action'] ?? '';
$target_user = $_GET['user'] ?? '';

if (empty($target_user)) {
    header("Location: dashboard.php");
    exit;
}

switch ($action) {
    case 'lock':
        // Enforce hard block for 24 hours
        $stmt = $pdo->prepare("UPDATE users SET locked_until = NOW() + INTERVAL 1 DAY WHERE username = ?");
        $stmt->execute([$target_user]);
        break;

    case 'unlock':
        // Nullify lock timer properties
        $stmt = $pdo->prepare("UPDATE users SET locked_until = NULL WHERE username = ?");
        $stmt->execute([$target_user]);
        break;

    case 'delete':
        // Remove individual profile structure
        $stmt = $pdo->prepare("DELETE FROM users WHERE username = ?");
        $stmt->execute([$target_user]);
        break;

    case 'edit':
        $new_role = $_GET['role'] ?? '';
        // Strict baseline input sanitization for accepted role spectrum
        if (in_array($new_role, ['user', 'analyst', 'admin'])) {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE username = ?");
            $stmt->execute([$new_role, $target_user]);
        }
        break;
}

// Redirect back seamlessly to dashboard display
header("Location: dashboard.php");
exit;