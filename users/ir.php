<?php
$host = "sql211.iceiy.com";
$user = "icei_42158488";
$password = "Cp4rsQgOqKty";
$database = "icei_42158488_ir_system";

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO("mysql:host=$host;dbname=$database", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $log = [
        'user' => $_POST['user'],
        'event' => $_POST['event'],
        'ip' => $_POST['ip'] ?: $_SERVER['REMOTE_ADDR']
    ];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO events (user, event_type, ip, raw) VALUES (?, ?, ?)");
        $stmt->execute([$log['user'], $log['event'], $log['ip'], json_encode($log)]);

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
                $stmt = $pdo->prepare("INSERT INTO incidents (user, rule_triggered, severity) VALUES (?, 'brute_force', 'high')");
                $stmt->execute([$log['user']]);
                $incident_id = $pdo->lastInsertId();

                contain_user($log['user']);

                $stmt = $pdo->prepare("INSERT INTO actions (incident_id, action, target) VALUES (?, 'disable_user', ?)");
                $stmt->execute([$incident_id, $log['user']]);
                
                $message = "Incident created! User {$log['user']} was contained.";
            } else {
                $message = "Event logged. Failed attempts: $count/5";
            }
        } else {
            $message = "Event logged successfully.";
        }

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        $message = "Error: " . $e->getMessage();
    }
}

function contain_user($user) {
    error_log("CONTAIN: Disabling $user");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Log Ingestion</title>
<style>
body{font-family:Segoe UI;background:#0f172a;color:#e2e8f0;padding:40px}
.form-box{background:#1e293b;padding:30px;border-radius:8px;max-width:500px;margin:auto}
input,select{width:100%;padding:10px;margin:10px 0;background:#0f172a;color:#e2e8f0;border:1px solid #334155;border-radius:4px}
button{background:#3b82f6;color:white;border:none;padding:12px;width:100%;border-radius:4px;cursor:pointer;font-size:16px}
button:hover{background:#2563eb}
.msg{padding:10px;margin-bottom:15px;border-radius:4px;background:#1e40af}
a{color:#3b82f6;text-decoration:none;display:inline-block;margin-top:20px}
</style>
</head>
<body>
<div class="form-box">
<h2>Submit Security Event</h2>

<?php if($message): ?>
<div class="msg"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST">
  <label>Username:</label>
  <input type="text" name="user" required placeholder="alice">
  
  <label>Event Type:</label>
  <select name="event" required>
    <option value="login_failed">login_failed</option>
    <option value="login_success">login_success</option>
    <option value="file_access">file_access</option>
  </select>
  
  <label>IP Address:</label>
  <input type="text" name="ip" placeholder="Leave blank for your IP">
  
  <button type="submit">Submit Event</button>
</form>

<a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>