<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=ir_system", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['admin'] = $user['username'];
        header("Location: dashboard.php");
        exit;
    }
    $error = "Invalid login credentials";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IR Admin Login</title>
    <style>
        :root {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --border: #334155;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --danger: #ef4444;
            --warning-bg: #451a03;
            --warning-border: #78350f;
            --warning-text: #fcd34d;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .box {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            padding: 40px;
            border-radius: 8px;
            width: 100%;
            max-width: 360px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        }

        h2 {
            margin: 0 0 8px 0;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-bottom: 24px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 8px 0 16px 0;
            background: var(--bg-main);
            color: var(--text-main);
            border: 1px solid var(--border);
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
        }

        label {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        button {
            background-color: var(--accent);
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            cursor: pointer;
            font-size: 100%;
            font-weight: 600;
            transition: background-color 0.2s;
            margin-top: 8px;
        }

        button:hover {
            background-color: var(--accent-hover);
        }

        .error-msg {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--danger);
            color: var(--danger);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .notice-box {
            margin-top: 24px;
            padding: 12px;
            border-radius: 6px;
            background-color: var(--warning-bg);
            border: 1px solid var(--warning-border);
            color: var(--warning-text);
            font-size: 0.825rem;
            line-height: 1.4;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Incident Response</h2>
    <div class="subtitle">Console Management Authentication</div>

    <?php if(isset($error)): ?>
        <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter admin username" required autocomplete="off">
        
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>
        
        <button type="submit">Sign In to Dashboard</button>
    </form>

    <div class="notice-box">
        <strong>⚠️ Security Notice:</strong> Default access credentials are open (`admin` / `admin123`). Ensure these are rotated immediately following deployment.
    </div>
</div>

</body>
</html>