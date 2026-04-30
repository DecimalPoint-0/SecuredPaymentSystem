<?php
require_once '../includes/db.php';
require_once '../includes/security.php';

check_auth('admin');

// Fetch all transactions with user and service info
$stmt = $pdo->query("SELECT t.*, u.username, u.full_name, u.email, s.name as service_name, c.name as category_name 
                     FROM transactions t 
                     JOIN users u ON t.user_id = u.id 
                     LEFT JOIN services s ON t.service_id = s.id
                     LEFT JOIN categories c ON s.category_id = c.id
                     ORDER BY t.created_at DESC");
$transactions = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing Records | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-hospital"></i> Admin Console</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="categories.php" class="nav-item"><i class="fas fa-hospital"></i> Manage Categories</a>
            <a href="fees.php" class="nav-item"><i class="fas fa-money-bill-wave"></i> Manage Fees</a>
            <a href="transactions.php" class="nav-item active"><i class="fas fa-exchange-alt"></i> Transactions</a>
            <a href="logs.php" class="nav-item"><i class="fas fa-list-ul"></i> Security Logs</a>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 1rem 0;">
            <a href="../logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="header">
            <div>
                <h1>Hospital Transactions</h1>
                <p style="color: var(--text-muted);">Comprehensive record of patient payments and billing history.</p>
            </div>
        </header>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Patient Details</th>
                        <th>Reference</th>
                        <th>Service/Category</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($transactions as $tx): ?>
                    <tr>
                        <td>
                            <strong><?php echo $tx['full_name'] ?: $tx['username']; ?></strong><br>
                            <small style="color: var(--text-muted);"><?php echo $tx['email']; ?></small>
                        </td>
                        <td><code><?php echo $tx['reference']; ?></code></td>
                        <td>
                            <?php if($tx['service_name']): ?>
                                <strong><?php echo $tx['service_name']; ?></strong><br>
                                <small style="color: var(--text-muted);"><?php echo $tx['category_name']; ?></small>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">Custom Payment</span>
                            <?php endif; ?>
                        </td>
                        <td>₦<?php echo number_format($tx['amount'], 2); ?></td>
                        <td>
                            <span class="badge badge-<?php echo ($tx['status'] == 'success' ? 'success' : ($tx['status'] == 'pending' ? 'warning' : 'danger')); ?>">
                                <?php echo ucfirst($tx['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y H:i', strtotime($tx['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
