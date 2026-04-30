<?php
require_once '../includes/db.php';
require_once '../includes/security.php';

check_auth('admin');

// Fetch all activity logs
$stmt = $pdo->query("SELECT l.*, u.username FROM activity_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC");
$logs = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Logs | SecuredPay</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .log-details { font-size: 0.85rem; color: var(--text-muted); font-family: monospace; }
        .ip-badge { font-size: 0.75rem; background: rgba(255,255,255,0.05); padding: 0.2rem 0.5rem; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-shield-halved"></i> SecuredPay Admin</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="transactions.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Transactions</a>
            <a href="logs.php" class="nav-item active"><i class="fas fa-list-ul"></i> Security Logs</a>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 1rem 0;">
            <a href="../logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="header">
            <div>
                <h1>Security Audit Logs</h1>
                <p style="color: var(--text-muted);">Real-time activity tracking for system audits.</p>
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($logs as $log): ?>
                    <tr>
                        <td><small><?php echo date('M j, Y H:i:s', strtotime($log['created_at'])); ?></small></td>
                        <td><strong><?php echo $log['username'] ?: 'System/Guest'; ?></strong></td>
                        <td>
                            <span class="badge" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-light);">
                                <?php echo $log['action']; ?>
                            </span>
                        </td>
                        <td class="log-details"><?php echo $log['details']; ?></td>
                        <td><code class="ip-badge"><?php echo $log['ip_address']; ?></code></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
