<?php
session_start();

// 1. SECURITY GUARD: If not logged in, boot them out to login page
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];
$username = htmlspecialchars($user['username']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - <?= ucfirst($role) ?></title>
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
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Responsive Layout Utilities */
        .dashboard-container {
            display: flex;
            width: 100%;
            flex-direction: column;
        }

        @media (min-width: 768px) {
            .dashboard-container {
                flex-direction: row;
            }
        }

        /* Sidebar Navigation */
        .sidebar {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 20px;
            flex-shrink: 0;
        }

        @media (min-width: 768px) {
            .sidebar {
                width: 240px;
                border-bottom: none;
                border-right: 1px solid var(--border);
            }
        }

        .sidebar h2 {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .role-badge {
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 9999px;
            background: var(--accent);
            text-transform: uppercase;
        }

        .sidebar nav a {
            display: block;
            color: var(--text-muted);
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 8px;
            transition: all 0.2s;
        }

        .sidebar nav a:hover, .sidebar nav a.active {
            background-color: var(--bg-main);
            color: var(--text-main);
        }

        .sidebar nav a.logout {
            color: var(--danger);
            margin-top: 2rem;
        }

        /* Main Content Area */
        .main-content {
            flex-grow: 1;
            padding: 20px;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 40px;
            }
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        header h1 {
            margin: 0;
            font-size: 1.75rem;
        }

        /* Responsive Grid Cards */
        .grid-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 640px) {
            .grid-cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .grid-cards {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
        }

        .card h3 {
            margin: 0 0 10px 0;
            color: var(--text-muted);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .card .value {
            font-size: 1.8rem;
            font-weight: bold;
            color: var(--text-main);
        }

        /* Context-Specific Blocks */
        .role-section {
            background-color: #1e1b4b; /* Subtle purple hue for distinction */
            border: 1px solid #4338ca;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <aside class="sidebar">
        <h2>Portal <span class="role-badge"><?= $role ?></span></h2>
        <nav>
            <a href="#" class="active">🏠 Overview</a>
            <a href="#">👤 Profile</a>
            <a href="#">⚙️ Settings</a>
            
            <?php if ($role === 'admin'): ?>
                <a href="admin/dashboard.php">🛠️ Admin Console</a>
            <?php elseif ($role === 'analyst'): ?>
                <a href="analyst/dashboard.php">📊 Analytics Panel</a>
            <?php endif; ?>

            <a href="logout.php" class="logout">🚪 Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <header>
            <div>
                <h1>Welcome Back, <?= $username ?>!</h1>
                <p style="color: var(--text-muted); margin: 5px 0 0 0;">Here is what's happening with your account today.</p>
            </div>
        </header>

        <div class="grid-cards">
            <div class="card">
                <h3>System Status</h3>
                <div class="value" style="color: #10b981;">● Operational</div>
            </div>
            <div class="card">
                <h3>Your Active Sessions</h3>
                <div class="value">1 Device</div>
            </div>
            <div class="card">
                <h3>Security Alerts</h3>
                <div class="value">0 Flags</div>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
            <div class="role-section" style="background-color: #451a03; border-color: #78350f;">
                <h3>⚡ Administrative Overview</h3>
                <p>You have root application access. You can oversee brute-force incidents, unlock user accounts, and review standard audit tracks.</p>
                <a href="admin/dashboard.php" style="color: #fbbf24; text-decoration: none; font-weight: bold;">Launch Complete Admin Dashboard →</a>
            </div>
        <?php endif; ?>

        <?php if ($role === 'analyst'): ?>
            <div class="role-section" style="background-color: #064e3b; border-color: #047857;">
                <h3>📊 Analyst Quick Actions</h3>
                <p>Security logging features are active. You can run diagnostics on raw logs, trace remote IPs, and look for anomalous login fail streaks.</p>
                <a href="analyst/dashboard.php" style="color: #34d399; text-decoration: none; font-weight: bold;">Open Security Operations Center →</a>
            </div>
        <?php endif; ?>

        <?php if ($role === 'user'): ?>
            <div class="role-section">
                <h3>🔒 Standard User Account</h3>
                <p>Your access is restricted to standard user actions. If you notice any weird activity under your login metrics, reach out to your system administrator immediately.</p>
            </div>
        <?php endif; ?>

    </main>
</div>

</body>
</html>