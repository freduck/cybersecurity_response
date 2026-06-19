<?php
session_start();

$host = "localhost";
$user = "root"; 
$password = ""; // XAMPP default is empty
$database = "ir_system"; // shorter name for local testing

try {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}

function log_event($pdo, $user, $event) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $log = ['user' => $user, 'event' => $event, 'ip' => $ip];
    
    $stmt = $pdo->prepare("INSERT INTO events (user, event_type, ip, raw) VALUES (?, ?, ?,?)");
    $stmt->execute([$user, $event, $ip, json_encode($log)]);
}

function is_admin() {
    return isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
}

function require_login() {
    if (!isset($_SESSION['user'])) {
        header("Location: login.php");
        exit;
    }
}
?>
