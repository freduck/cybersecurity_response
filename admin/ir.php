<?php
// Your DB connection
$host = "sql211.iceiy.com";
$user = "icei_42158488";
$password = "Cp4rsQgOqKty";
$database = "icei_42158488_ir_system";

$pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

// Simulate ingesting a log - replace with reading from file/syslog
$log = json_decode(file_get_contents('php://stdin'), true);

try {
    $pdo->beginTransaction();

    // Log the event
    $stmt = $pdo->prepare("INSERT INTO events (user, event_type, ip, raw) VALUES (?, ?, ?)");
    $stmt->execute([$log['user'], $log['event'], $log['ip'], json_encode($log)]);

    // Detection rule: >5 failed logins in 60 seconds
    if ($log['event'] === 'login_failed') {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM events 
             WHERE user=? 
             AND event_type='login_failed' 
             AND ts > NOW() - INTERVAL 60 SECOND"
        );
        $stmt->execute([$log['user']]);
        $count = $stmt->fetchColumn();

        if ($count >= 5) {
            // Create incident
            $stmt = $pdo->prepare("INSERT INTO incidents (user, rule_triggered, severity) VALUES (?, 'brute_force', 'high')");
            $stmt->execute([$log['user']]);
            $incident_id = $pdo->lastInsertId();

            // Containment - replace with real API call
            contain_user($log['user']);

            // Log action
            $stmt = $pdo->prepare("INSERT INTO actions (incident_id, action, target) VALUES (?, 'disable_user', ?)");
            $stmt->execute([$incident_id, $log['user']]);
        }
    }

    $pdo->commit();
} catch (Exception $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
}

function contain_user($user) {
    // Replace with actual API call: AD, CrowdStrike, etc.
    error_log("CONTAIN: Disabling $user");
}