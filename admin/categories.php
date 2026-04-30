<?php
require_once '../includes/db.php';
require_once '../includes/security.php';

check_auth('admin');

$error = '';
$success = '';

// Handle Category Addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_category'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $error = "Security validation failed.";
    } else {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);

        if (empty($name)) {
            $error = "Category name is required.";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
                $stmt->execute([$name, $description]);
                $success = "Category added successfully!";
                log_activity($pdo, $_SESSION['user_id'], "Add Category", "Created department: $name");
            } catch (PDOException $e) {
                $error = "Category already exists or database error.";
            }
        }
    }
}

// Handle Category Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    $success = "Category deleted successfully.";
    log_activity($pdo, $_SESSION['user_id'], "Delete Category", "Deleted category ID: $id");
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Categories | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .form-card { background: var(--card); border: 1px solid var(--border); padding: 2rem; border-radius: 1.5rem; margin-bottom: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; color: var(--text-muted); font-size: 0.9rem; }
        input, textarea { width: 100%; padding: 0.8rem 1rem; background: rgba(0,0,0,0.2); border: 1px solid var(--border); border-radius: 0.75rem; color: white; font-size: 1rem; box-sizing: border-box; }
        input:focus { border-color: var(--primary); outline: none; }
        .btn-primary { background: var(--primary); color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 0.75rem; cursor: pointer; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.3s; }
        .btn-primary:hover { background: var(--secondary); transform: translateY(-2px); }
        .alert { padding: 1rem; border-radius: 0.75rem; margin-bottom: 1.5rem; font-size: 0.9rem; }
        .alert-error { background: rgba(239, 68, 68, 0.1); color: var(--danger); border: 1px solid rgba(239, 68, 68, 0.2); }
        .alert-success { background: rgba(16, 185, 129, 0.1); color: var(--success); border: 1px solid rgba(16, 185, 129, 0.2); }
        .delete-btn { color: var(--danger); text-decoration: none; font-size: 1.1rem; transition: 0.3s; }
        .delete-btn:hover { color: #ff6b6b; transform: scale(1.1); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo"><i class="fas fa-shield-halved"></i> Admin Console</div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="categories.php" class="nav-item active"><i class="fas fa-hospital"></i> Manage Categories</a>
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
                <h1>Hospital Departments</h1>
                <p style="color: var(--text-muted);">Manage billable categories for hospital services.</p>
            </div>
        </header>

        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

        <div class="form-card">
            <h3>Add New Category</h3>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="form-group">
                    <label>Department Name</label>
                    <input type="text" name="name" required placeholder="e.g. Laboratory, Pharmacy">
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Brief description of the department..."></textarea>
                </div>
                <button type="submit" name="add_category" class="btn-primary"><i class="fas fa-plus"></i> Create Category</button>
            </form>
        </div>

        <div class="table-card">
            <div class="table-header"><h3>Existing Categories</h3></div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($categories)): ?>
                        <tr><td colspan="5" style="text-align: center; padding: 2rem;">No categories found.</td></tr>
                    <?php else: ?>
                        <?php foreach($categories as $cat): ?>
                        <tr>
                            <td>#<?php echo $cat['id']; ?></td>
                            <td><strong><?php echo $cat['name']; ?></strong></td>
                            <td style="color: var(--text-muted);"><?php echo $cat['description']; ?></td>
                            <td><?php echo date('M j, Y', strtotime($cat['created_at'])); ?></td>
                            <td>
                                <a href="?delete=<?php echo $cat['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure? This will delete all services in this category.')"><i class="fas fa-trash"></i></a>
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
