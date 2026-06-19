<?php
session_start();

// Check if a session signature already exists to dynamically alter the navigation options
$isLoggedIn = false;
$dashboardUrl = 'login.php';

if (isset($_SESSION['admin'])) {
    $isLoggedIn = true;
    $dashboardUrl = 'dashboard.php'; // Admin dashboard path
} elseif (isset($_SESSION['user'])) {
    $isLoggedIn = true;
    // Route standard users or analysts back to the shared root/sub dashboard file
    $dashboardUrl = ($_SESSION['user']['role'] === 'user') ? 'dashboard.php' : $_SESSION['user']['role'] . '/dashboard.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecOps Core - IR Control Hub</title>
    <style>
        :root {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --border: #334155;
            --text-main: #e2e8f0;
            --text-muted: #94a3b8;
            --accent: #3b82f6;
            --accent-hover: #2563eb;
            --success: #10b981;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Responsive Navigation Bar */
        nav {
            background-color: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 15px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav .logo {
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: 0.05em;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        nav .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        nav .nav-links a {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        nav .nav-links a:hover {
            color: var(--text-main);
        }

        nav .nav-links .cta-btn {
            background-color: var(--accent);
            color: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        nav .nav-links .cta-btn:hover {
            background-color: var(--accent-hover);
        }

        nav .nav-links .status-btn {
            background-color: rgba(16, 185, 129, 0.1);
            border: 1px solid var(--success);
            color: var(--success);
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 600;
        }

        /* Hero / Content Section */
        main {
            flex-grow: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 40px 24px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .hero {
            text-align: center;
            max-width: 700px;
            margin: 40px auto 60px auto;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 1.15rem;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* Responsive Feature Grid */
        .features-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            margin-top: 20px;
        }

        @media (min-width: 768px) {
            .features-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .feature-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 30px;
            transition: transform 0.2s, border-color 0.2s;
        }

        .feature-card:hover {
            transform: translateY(-2px);
            border-color: #475569;
        }

        .feature-card .icon {
            font-size: 2rem;
            margin-bottom: 16px;
        }

        .feature-card h3 {
            margin: 0 0 12px 0;
            font-size: 1.25rem;
        }

        .feature-card p {
            color: var(--text-muted);
            margin: 0;
            font-size: 0.95rem;
            line-height: 1.5;
        }
.btn{
    padding: 10px;
    width: 200px;
    background-color: cadetblue;
    color:white;
    margin: 50px 0 0 0;
    text-decoration: none;
}
        footer {
            text-align: center;
            padding: 24px;
            color: var(--text-muted);
            font-size: 0.85rem;
            border-top: 1px solid var(--border);
            background-color: rgba(30, 41, 59, 0.4);
        }
    </style>
</head>
<body>

    <!-- Responsive Navigation Bar -->
    <nav>
        <a href="index.php" class="logo">🛡️ SecOps Core</a>
        <div class="nav-links">
            <a href="#">Documentation</a>
            <a href="#">System Metrics</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= $dashboardUrl ?>" class="status-btn">⚡ Enter Console</a>
            <?php else: ?>
                <a href="login.php" class="cta-btn">Portal Sign In</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content Context -->
    <main>
        <div class="hero">
            <h1>
Development of an intelligent cybersecurity incident response system for automated detection and containment of security threats
                <!-- Unified Incident Response & SIEM Operations -->


            </h1>
            <p>

                Enterprise threat telemetry monitoring, behavioral brute-force detection mitigation, and access containment infrastructure built for real-time asset defense operations.


            </p>
            
            <?php if ($isLoggedIn): ?>
                <a href="<?= $dashboardUrl ?>" class="cta-btn" style="text-decoration: none; padding: 12px 28px; font-size: 1rem; display: inline-block; border-radius: 6px;">Return to Command Center</a>
            <?php else: ?>
                <a href="login.php" class="cta-btn" style="text-decoration: none; padding: 12px 28px; font-size: 1rem; display: inline-block; border-radius: 6px;">Initialize Terminal Authentication</a>
            <?php endif; ?>
        </div>

        <!-- System Architecture Capability Spotlights -->
        <div class="features-grid">
            <div class="feature-card">
                <div class="icon">🚨</div>
                <h3>Live Incident Mitigation</h3>
                <p>Isolate and contain anomalous network user profiles immediately. Automated rules flag continuous access irregularities within rolling thresholds.</p>
            </div>
            <div class="feature-card">
                <div class="icon">📊</div>
                <h3>SIEM Audit Streaming</h3>
                <p>Comprehensive logging telemetry traces actions natively at the driver database layer, logging structural event updates chronologically.</p>
            </div>
            <div class="feature-card">
                <div class="icon">👥</div>
                <h3>Identity Access Governance</h3>
                <p>Administrative control parameters allowing prompt manual overrides over profile permissions, lockout adjustments, and credential lifecycles.</p>
            </div>
        </div>
    </main>

    <!-- Footer Area -->
    <footer>
        &copy; <?= date('Y') ?> 
         Threat Management System. 
         <p>Develloped By Fredricson Dev <br> <a class="btn" href="http://fredricksondev.iceiy.com">FDEV</a></p>
    </footer>

</body>
</html>