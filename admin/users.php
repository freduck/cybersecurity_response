<?php
require '../config.php';
require_login();

if (!is_admin()) die("Access denied");

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (strlen($password) < 6) {
        $message = "Password must be 6+ characters";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $role]);
            log_event($pdo, $_SESSION['user']['username'], 'user_created');
            $message = "User $username created successfully!";
        } catch (PDOException $e) {
            $message = "Username already exists";
        }
    }
}

// Show all users
$users = $pdo->query("SELECT id, username, role, is_active, locked_until, created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Add User - Admin</title>
<style>
body{font-family:Segoe UI;background:#0f172a;color:#e2e8f0;padding:40px}
.box{background:#1e293b;padding:30px;border-radius:8px;max-width:700px;margin:auto;margin-bottom:30px}
input,select{width:100%;padding:10px;margin:10px 0;background:#0f172a;color:#e2e8f0;border:1px solid #334155;border-radius:4px;box-sizing:border-box}
button{background:#3b82f6;color:white;border:none;padding:12px;width:100%;border-radius:4px;cursor:pointer}
.msg{padding:10px;margin-bottom:15px;border-radius:4px;background:#16a34a}
table{width:100%;border-collapse:collapse;margin-top:20px}
th,td{padding:10px;border-bottom:1px solid #334155;text-align:left}
th{background:#0f172a}
a{color:#3b82f6;text-decoration:none}
</style>
</head>
<body>
<div class="box">
<h2>Add New User</h2>
<?php if($message): ?><div class="msg"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="POST">
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <select name="role" required>
    <option value="user">User</option>
    <option value="admin">Admin</option>
  </select>
  <button type="submit">Create User</button>
</form>
</div>

<div class="box">
<h3>All Users</h3>
<table>
<tr><th>ID</th><th>Username</th><th>Role</th><th>Status</th><th>Created</th></tr>
<?php foreach($users as $u): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= htmlspecialchars($u['username']) ?></td>
  <td><?= $u['role'] ?></td>
  <td>
    <?= $u['is_active'] ? 'Active' : 'Disabled' ?>
    <?= $u['locked_until'] ? ' | Locked til '.$u['locked_until'] : '' ?>
  </td>
  <td><?= $u['created_at'] ?></td>
</tr>
<?php endforeach; ?>
</table>
<a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>


