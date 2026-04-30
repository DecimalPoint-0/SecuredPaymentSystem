<?php
require_once '../includes/db.php';
require_once '../includes/security.php';

check_auth('admin');

// Statistics
$total_users = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$total_transactions = $pdo->query("SELECT COUNT(*) FROM transactions WHERE status = 'success'")->fetchColumn();
$total_revenue = $pdo->query("SELECT SUM(amount) FROM transactions WHERE status = 'success'")->fetchColumn() ?: 0;
$pending_payments = $pdo->query("SELECT COUNT(*) FROM transactions WHERE status = 'pending'")->fetchColumn();

// Recent transactions with service info
$recent_transactions = $pdo->query("
    SELECT t.*, u.username, u.full_name, s.name as service_name 
    FROM transactions t 
    JOIN users u ON t.user_id = u.id 
    LEFT JOIN services s ON t.service_id = s.id
    ORDER BY t.created_at DESC LIMIT 5
")->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-hospital"></i> Admin Console</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="categories.php" class="nav-item"><i class="fas fa-hospital"></i> Manage Categories</a>
            <a href="fees.php" class="nav-item"><i class="fas fa-money-bill-wave"></i> Manage Fees</a>
            <a href="transactions.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Transactions</a>
            <a href="logs.php" class="nav-item"><i class="fas fa-list-ul"></i> Security Logs</a>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 1rem 0;">
            <a href="../logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="header">
            <div>
                <h1>Hospital Overview</h1>
                <p style="color: var(--text-muted);">Monitoring billing activities for Rehoboth Specialist Hospital.</p>
            </div>
            <div class="user-profile" style="display: flex; align-items: center; gap: 1rem;">
                <span>Administrator</span>
                <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--primary); display: flex; align-items: center; justify-content: center;"><i class="fas fa-user-md"></i></div>
            </div>
        </header>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Revenue</div>
                <div class="value">₦<?php echo number_format($total_revenue, 2); ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Total Bills Paid</div>
                <div class="value"><?php echo $total_transactions; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Registered Patients</div>
                <div class="value"><?php echo $total_users; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Pending Payments</div>
                <div class="value"><?php echo $pending_payments; ?></div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-header">
                <h3>Recent Billing Activities</h3>
                <a href="transactions.php" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">View All Records</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Patient</th>
                        <th>Service / Fee</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($recent_transactions)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 3rem;">No recent payment activities.</td></tr>
                    <?php else: ?>
                        <?php foreach($recent_transactions as $tx): ?>
                        <tr>
                            <td><strong><?php echo $tx['full_name'] ?: $tx['username']; ?></strong></td>
                            <td><span style="color: var(--text-muted);"><?php echo $tx['service_name'] ?: 'Custom Bill'; ?></span></td>
                            <td>₦<?php echo number_format($tx['amount'], 2); ?></td>
                            <td>
                                <span class="badge badge-<?php echo ($tx['status'] == 'success' ? 'success' : ($tx['status'] == 'pending' ? 'warning' : 'danger')); ?>">
                                    <?php echo ucfirst($tx['status']); ?>
                                </span>
                            </td>
                            <td><?php echo date('M j, Y H:i', strtotime($tx['created_at'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
