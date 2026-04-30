<?php
require_once '../includes/db.php';
require_once '../includes/security.php';

check_auth('admin');

$error = '';
$success = '';

// Handle Service Addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error = "Security validation failed.";
    } else {
        $category_id = (int)$_POST['category_id'];
        $name = sanitize($_POST['name']);
        $amount = (float)$_POST['amount'];

        if (empty($name) || $category_id <= 0 || $amount <= 0) {
            $error = "All fields are required and must be valid.";
        } else {
            $stmt = $pdo->prepare("INSERT INTO services (category_id, name, amount) VALUES (?, ?, ?)");
            $stmt->execute([$category_id, $name, $amount]);
            $success = "Service/Fee added successfully!";
            log_activity($pdo, $_SESSION['user_id'], "Add Service", "Created fee: $name (₦$amount)");
        }
    }
}

// Handle Service Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Service deleted successfully.";
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$services = $pdo->query("SELECT s.*, c.name as category_name FROM services s JOIN categories c ON s.category_id = c.id ORDER BY c.name ASC, s.name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fees | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .form-card { background: var(--card); border: 1px solid var(--border); padding: 2rem; border-radius: 1.5rem; margin-bottom: 2rem; }
        .form-row { display: grid; grid-template-columns: 1fr 2fr 1fr; gap: 1rem; align-items: end; }
        .form-group { margin-bottom: 0; }
        label { display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-size: 0.9rem; }
        select, input { width: 100%; padding: 0.8rem 1rem; background: rgba(0,0,0,0.2); border: 1px solid var(--border); border-radius: 0.75rem; color: white; font-size: 1rem; box-sizing: border-box; }
        select:focus, input:focus { border-color: var(--primary); outline: none; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 0.75rem; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn-primary:hover { background: var(--secondary); transform: translateY(-2px); }
        .alert { padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem; font-size: 0.9rem; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-shield-halved"></i> Admin Console</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="categories.php" class="nav-item"><i class="fas fa-hospital"></i> Manage Categories</a>
            <a href="fees.php" class="nav-item active"><i class="fas fa-money-bill-wave"></i> Manage Fees</a>
            <a href="transactions.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Transactions</a>
            <a href="logs.php" class="nav-item"><i class="fas fa-list-ul"></i> Security Logs</a>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 1rem 0;">
            <a href="../logout.php" class="nav-item" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <header class="header">
            <div>
                <h1>Service Fees</h1>
                <p style="color: var(--text-muted);">Manage prices for different medical services and consultations.</p>
            </div>
        </header>

        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

        <div class="form-card">
            <h3>Define New Service Fee</h3>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Service Name</label>
                        <input type="text" name="name" required placeholder="e.g. Adult Consultation, Malaria Test">
                    </div>
                    <div class="form-group">
                        <label>Amount (NGN)</label>
                        <input type="number" name="amount" step="0.01" required placeholder="0.00">
                    </div>
                    <button type="submit" name="add_service" class="btn-primary">Add Fee</button>
                </div>
            </form>
        </div>

        <div class="table-card">
            <div class="table-header"><h3>Current Fees Schedule</h3></div>
            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Service Name</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($services)): ?>
                        <tr><td colspan="4" style="text-align: center; padding: 2rem;">No services defined yet.</td></tr>
                    <?php else: ?>
                        <?php foreach($services as $sv): ?>
                        <tr>
                            <td><span class="badge badge-warning" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-light);"><?php echo $sv['category_name']; ?></span></td>
                            <td><strong><?php echo $sv['name']; ?></strong></td>
                            <td>₦<?php echo number_format($sv['amount'], 2); ?></td>
                            <td>
                                <a href="?delete=<?php echo $sv['id']; ?>" style="color: var(--danger);" onclick="return confirm('Delete this fee?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
