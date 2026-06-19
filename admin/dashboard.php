<?php
session_start();

// 1. SECURITY AUDIT: Ensure user has authenticated admin privileges
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

require '../config.php'; // Using your PDO connection instance

// 2. ACTION HANDLER: MANAGE SECURITY MITIGATION (INCIDENT CONTAINMENT)
if (isset($_GET['contain'])) {
    $target_user = $_GET['contain'];
    
    // Contain open incident tickets
    $stmt = $pdo->prepare("UPDATE incidents SET status='contained' WHERE user=? AND status='open'");
    $stmt->execute([$target_user]);
    
    // Automatically apply dynamic security lockout
    $stmt = $pdo->prepare("UPDATE users SET locked_until = NOW() + INTERVAL 1 HOUR WHERE username=?");
    $stmt->execute([$target_user]);
    
    header("Location: dashboard.php");
    exit;
}

// 3. ACTION HANDLER: USER ADMINISTRATIVE CONTROLS (LOCK, UNLOCK, DELETE, EDIT)
if (isset($_GET['action']) && isset($_GET['user'])) {
    $action = $_GET['action'];
    $target_user = $_GET['user'];

    switch ($action) {
        case 'lock':
            // Enforce explicit block for 24 hours
            $stmt = $pdo->prepare("UPDATE users SET locked_until = NOW() + INTERVAL 1 DAY WHERE username = ?");
            $stmt->execute([$target_user]);
            break;

        case 'unlock':
            // Reset lock timer properties
            $stmt = $pdo->prepare("UPDATE users SET locked_until = NULL WHERE username = ?");
            $stmt->execute([$target_user]);
            break;

        case 'delete':
            // Purge profile structure from directory
            $stmt = $pdo->prepare("DELETE FROM users WHERE username = ?");
            $stmt->execute([$target_user]);
            break;

        case 'edit':
            $new_role = $_GET['role'] ?? '';
            // Input validation for safety spectrum roles
            if (in_array($new_role, ['user', 'analyst', 'admin'])) {
                $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE username = ?");
                $stmt->execute([$new_role, $target_user]);
            }
            break;
    }
    
    header("Location: dashboard.php");
    exit;
}

// 4. SEARCH & DATA SELECTION EXTRACTION 
$search = $_GET['search'] ?? '';

// Query Incidents Panel
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM incidents WHERE user LIKE ? ORDER BY created_at DESC");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM incidents ORDER BY created_at DESC");
}
$incidents = $stmt->fetchAll();

// Query System Events Logs
$events_stmt = $pdo->query("SELECT * FROM events ORDER BY ts DESC LIMIT 50");
$events = $events_stmt->fetchAll();

// Query Application Users 
$users_stmt = $pdo->query("SELECT id, username, role, is_active, locked_until FROM users ORDER BY username ASC");
$users = $users_stmt->fetchAll();

// Set safe displaying operational signature name
$current_admin = htmlspecialchars($_SESSION['user']['username'] ?? $_SESSION['admin']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IR Command Console</title>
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
            --success: #10b981;
            --warning: #f59e0b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            margin: 0;
            padding: 24px;
        }

        .header-bar {
            display: flex;
            flex-direction: column;
            gap: 16px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        @media (min-width: 768px) {
            .header-bar {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        h2, h3 {
            margin: 0;
            font-weight: 600;
        }

        .actions-group {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        input[type=text] {
            padding: 10px 16px;
            width: 260px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--bg-card);
            color: var(--text-main);
            outline: none;
            transition: border-color 0.2s;
        }

        input[type=text]:focus {
            border-color: var(--accent);
        }

        .logout-btn {
            color: var(--text-muted);
            text-decoration: none;
            padding: 8px 16px;
            border: 1px solid var(--border);
            border-radius: 6px;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            color: var(--danger);
            border-color: var(--danger);
            background: rgba(239, 68, 68, 0.05);
        }

        /* Layout Grid System */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 30px;
        }

        @media (min-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: 3fr 2fr;
            }
            .full-width-panel {
                grid-column: span 2;
            }
        }

        .panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 20px;
            overflow: hidden;
        }

        .panel-header {
            margin-bottom: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        /* Table Control Styles */
        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 0.9rem;
        }

        th {
            background-color: rgba(15, 23, 42, 0.6);
            color: var(--text-muted);
            padding: 12px;
            font-weight: 500;
            border-bottom: 2px solid var(--border);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }

        tr:hover td {
            background-color: rgba(255, 255, 255, 0.02);
        }

        /* Dynamic Visual Indicators */
        .badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge.open { background: rgba(239, 68, 68, 0.15); color: var(--danger); border: 1px solid var(--danger); }
        .badge.contained { background: rgba(16, 185, 129, 0.15); color: var(--success); border: 1px solid var(--success); }
        
        .severity-high { border-left: 4px solid var(--danger); }
        .severity-medium { border-left: 4px solid var(--warning); }
        .severity-low { border-left: 4px solid var(--accent); }

        /* Unified Custom Control Buttons */
        .action-btn {
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            cursor: pointer;
            border: none;
        }
        .btn-edit { background: #475569; color: white; }
        .btn-lock { background: var(--warning); color: white; }
        .btn-unlock { background: var(--success); color: white; }
        .btn-delete { background: var(--danger); color: white; }
        .contain-btn { background: var(--danger); color: white; text-decoration: none; font-size: 0.8rem; padding: 6px 12px; border-radius: 4px; font-weight: 600;}
        .contain-btn:hover { background: #b91c1c; }
    </style>
</head>
<body>

<div class="header-bar">
    <div>
        <h2>SOC Command Console</h2>
        <span style="color: var(--text-muted); font-size: 0.875rem;">Operator Signature: <strong><?= $current_admin ?></strong></span>
    </div>
    <div class="actions-group">
        <form method="GET">
            <input type="text" name="search" placeholder="Filter operational target..." value="<?= htmlspecialchars($search) ?>">
        </form>
        <a href="../logout.php" class="logout-btn">Terminate Session</a>
    </div>
</div>

<div class="dashboard-grid">

    <div class="panel">
        <div class="panel-header">
            <h3>🚨 Active Threats & Incidents</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Target User</th>
                        <th>Rule Triggered</th>
                        <th>Severity</th>
                        <th>Timestamp</th>
                        <th>Status</th>
                        <th>Mitigation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($incidents)): ?>
                        <tr><td colspan="6" style="color: var(--text-muted); text-align: center;">No registered incidents discovered.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($incidents as $i): ?>
                        <tr class="severity-<?= htmlspecialchars($i['severity']) ?>">
                            <td><strong><?= htmlspecialchars($i['user']) ?></strong></td>
                            <td><code><?= htmlspecialchars($i['rule_triggered']) ?></code></td>
                            <td><?= strtoupper($i['severity']) ?></td>
                            <td><?= $i['created_at'] ?></td>
                            <td><span class="badge <?= $i['status'] ?>"><?= $i['status'] ?></span></td>
                            <td>
                                <?php if($i['status'] == 'open'): ?>
                                    <a class="contain-btn" href="dashboard.php?contain=<?= urlencode($i['user']) ?>">Isolate Asset</a>
                                <?php else: ?>
                                    <span style="color: var(--text-muted); font-size: 0.85rem;">Mitigated</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h3>👥 System Users Directory</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Context</th>
                        <th>State</th>
                        <th>Lock Profile</th>
                        <th style="text-align: right;">Administrative Control</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <?php $isLocked = ($u['locked_until'] && strtotime($u['locked_until']) > time()); ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
                            <td><code><?= htmlspecialchars($u['role']) ?></code></td>
                            <td>
                                <span style="color: <?= $u['is_active'] ? 'var(--success)' : 'var(--text-muted)' ?>">
                                    <?= $u['is_active'] ? '● Active' : '○ Disabled' ?>
                                </span>
                            </td>
                            <td style="font-size: 0.8rem; color: var(--text-muted);">
                                <?= $isLocked ? '🔒 Locked' : '🔓 Clear' ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 6px; justify-content: flex-end;">
                                    <button onclick="editUser('<?= htmlspecialchars($u['username']) ?>', '<?= htmlspecialchars($u['role']) ?>')" class="action-btn btn-edit">Edit</button>

                                    <?php if ($isLocked): ?>
                                        <a href="dashboard.php?action=unlock&user=<?= urlencode($u['username']) ?>" class="action-btn btn-unlock">Unlock</a>
                                    <?php else: ?>
                                        <a href="dashboard.php?action=lock&user=<?= urlencode($u['username']) ?>" class="action-btn btn-lock">Lock</a>
                                    <?php endif; ?>

                                    <a href="dashboard.php?action=delete&user=<?= urlencode($u['username']) ?>" onclick="return confirm('Purge access for user <?= htmlspecialchars($u['username']) ?> permanently?');" class="action-btn btn-delete">Delete</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel full-width-panel">
        <div class="panel-header">
            <h3>📊 Raw System Audit Events Stream</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Event ID</th>
                        <th>Target User Context</th>
                        <th>Action Performed</th>
                        <th>Logged Clock Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($events)): ?>
                        <tr><td colspan="4" style="color: var(--text-muted); text-align: center;">Audit streams are empty.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($events as $e): ?>
                        <tr>
                            <td><span style="color: var(--text-muted);">#<?= $e['id'] ?? 'N/A' ?></span></td>
                            <td><strong><?= htmlspecialchars($e['user'] ?? 'SYSTEM') ?></strong></td>
                            <td>
                                <span style="color: <?= ($e['event_type'] ?? '') == 'login_failed' ? 'var(--danger)' : 'var(--success)' ?>">
                                    <?= htmlspecialchars($e['event_type'] ?? 'unknown_event') ?>
                                </span>
                            </td>
                            <td><?= $e['ts'] ?? 'Undefined' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script>
function editUser(username, currentRole) {
    const newRole = prompt(`Modify system security context role for ${username}:\nOptions: user, analyst, admin`, currentRole);
    if (newRole !== null && newRole !== '') {
        window.location.href = `dashboard.php?action=edit&user=${encodeURIComponent(username)}&role=${encodeURIComponent(newRole)}`;
    }
}
</script>

</body>
</html>