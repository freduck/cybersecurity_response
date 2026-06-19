<?php
require 'config.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $ip = $_SERVER['REMOTE_ADDR'];

    // Check if user exists and is active
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        // Check if locked
        if ($user['locked_until'] && strtotime($user['locked_until']) > time()) {
            $message = "Account locked until " . $user['locked_until'];
        } 
        elseif ($user['is_active'] == 0) {
            $message = "Account disabled. Contact admin.";
            log_event($pdo, $username, 'login_failed');
        }
        elseif (password_verify($password, $user['password_hash'])) {
            // Success: reset lock, log, start session
            $pdo->prepare("UPDATE users SET locked_until = NULL WHERE id = ?")->execute([$user['id']]);
            log_event($pdo, $username, 'login_success');
            
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'role' => $user['role']
            ];

            // Switch routing dynamically based on role type
            switch ($_SESSION['user']['role']) {
                case 'admin':
                    header('Location: admin/dashboard.php');
                    exit;
                case 'analyst':
                    header('Location: analyst/dashboard.php');
                    exit;
                case 'user':
                    header('Location: dashboard.php');
                    exit;
                default:
                    header('Location: dashboard.php');
                    exit;
            }
        } else {
            // Failed login
            log_event($pdo, $username, 'login_failed');
            
            // Check brute force: 5 fails in 60s
            $stmt = $pdo->prepare(
                "SELECT COUNT(*) FROM events 
                 WHERE user=? AND event_type='login_failed' 
                 AND ts > NOW() - INTERVAL 60 SECOND"
            );
            $stmt->execute([$username]);
            $count = $stmt->fetchColumn();

            if ($count >= 5) {
                $pdo->prepare("INSERT INTO incidents (user, rule_triggered, severity) VALUES (?, 'brute_force', 'high')")->execute([$username]);
                $incident_id = $pdo->lastInsertId();
                
                // Lock user for 1 hour
                $pdo->prepare("UPDATE users SET locked_until = NOW() + INTERVAL 1 HOUR WHERE username = ?")->execute([$username]);
                $pdo->prepare("INSERT INTO actions (incident_id, action, target) VALUES (?, 'lock_user', ?)")->execute([$incident_id, $username]);
                
                $message = "Too many failed attempts. Account locked 1 hour.";
            } else {
                $message = "Invalid login. Attempts: $count/5";
            }
        }
    } else {
        $message = "Invalid login";
        log_event($pdo, $username, 'login_failed');
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{font-family:Segoe UI;background:#0f172a;color:#e2e8f0;display:flex;align-items:center;justify-content:center;height:100vh;margin:0}
.box{background:#1e293b;padding:40px;border-radius:8px;width:350px}
input{width:100%;padding:12px;margin:10px 0;background:#0f172a;color:#e2e8f0;border:1px solid #334155;border-radius:4px;box-sizing:border-box}
button{background:#3b82f6;color:white;border:none;padding:12px;width:100%;border-radius:4px;cursor:pointer;font-size:16px}
button:hover{background:#2563eb}
.msg{padding:10px;margin-bottom:15px;border-radius:4px;background:#dc2626}
</style>
</head>
<body>
<div class="box">
<h2>Login</h2>
<?php if($message): ?><div class="msg"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="POST">
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit">Login</button>
</form>
</div>
</body>
</html>