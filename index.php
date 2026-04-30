<?php
require_once 'includes/db.php';
require_once 'includes/security.php';

check_auth();

$user_id = $_SESSION['user_id'];

// Fetch all categories and their services for the payment form
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$all_services = $pdo->query("SELECT * FROM services ORDER BY name ASC")->fetchAll();

// Fetch user transactions joined with service info
$stmt = $pdo->prepare("
    SELECT t.*, s.name as service_name 
    FROM transactions t 
    LEFT JOIN services s ON t.service_id = s.id 
    WHERE t.user_id = ? 
    ORDER BY t.created_at DESC
");
$stmt->execute([$user_id]);
$transactions = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard | <?php echo SITE_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #14b8a6; /* Medical Teal */
            --secondary: #0d9488;
            --success: #22c55e;
            --danger: #ef4444;
            --dark: #0f172a;
            --glass: rgba(255, 255, 255, 0.03);
            --text: #f8fafc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: #0f172a;
            color: var(--text);
            margin: 0;
            min-height: 100vh;
        }

        .navbar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(10px);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo { font-size: 1.3rem; font-weight: 600; color: var(--primary); display: flex; align-items: center; gap: 0.7rem; }

        .nav-links a { color: #94a3b8; text-decoration: none; margin-left: 1.5rem; transition: 0.3s; font-size: 0.9rem; }
        .nav-links a:hover { color: var(--primary); }
        .logout-btn { color: var(--danger) !important; font-weight: 600; }

        .container { max-width: 1100px; margin: 2rem auto; padding: 0 1.5rem; }

        .welcome-section { margin-bottom: 2.5rem; }
        .welcome-section h1 { font-size: 2.2rem; margin-bottom: 0.3rem; }
        .welcome-section p { color: #94a3b8; font-size: 1rem; }

        .payment-box {
            background: linear-gradient(135deg, #134e4a, #0f172a);
            padding: 2.5rem;
            border-radius: 2rem;
            margin-bottom: 3rem;
            border: 1px solid rgba(20, 184, 166, 0.2);
            box-shadow: 0 20px 40px -15px rgba(0,0,0,0.5);
        }
        .payment-box h2 { font-size: 1.8rem; margin-bottom: 1rem; }
        .payment-box p { color: #94a3b8; margin-bottom: 2rem; font-size: 0.95rem; }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 2rem;
            text-align: left;
        }

        .field-group { display: flex; flex-direction: column; gap: 0.5rem; }
        label { font-size: 0.85rem; color: #94a3b8; padding-left: 0.5rem; }

        select, .amount-display {
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(255,255,255,0.1);
            color: white;
            padding: 1rem;
            border-radius: 0.75rem;
            font-size: 1rem;
            width: 100%;
            transition: 0.3s;
        }
        select:focus { border-color: var(--primary); outline: none; }
        .amount-display { font-weight: 600; border-color: var(--primary); }

        .pay-btn {
            background: var(--primary);
            color: white;
            padding: 1.2rem 4rem;
            border-radius: 1rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1.1rem;
            width: 100%;
            margin-top: 1rem;
        }
        .pay-btn:hover { background: var(--secondary); transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(20, 184, 166, 0.4); }
        .pay-btn:disabled { background: #334155; cursor: not-allowed; transform: none; box-shadow: none; }

        .transaction-section h3 { margin-bottom: 1.5rem; font-size: 1.5rem; }
        .table-container {
            background: var(--glass);
            border-radius: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            overflow: hidden;
        }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 1.2rem 1.5rem; background: rgba(255, 255, 255, 0.02); color: #94a3b8; font-weight: 500; font-size: 0.85rem; }
        td { padding: 1.2rem 1.5rem; border-top: 1px solid rgba(255, 255, 255, 0.05); font-size: 0.9rem; }

        .status { padding: 0.3rem 0.7rem; border-radius: 2rem; font-size: 0.75rem; font-weight: 600; }
        .status-success { background: rgba(34, 197, 94, 0.1); color: var(--success); }
        .status-pending { background: rgba(234, 179, 8, 0.1); color: #eab308; }
        .status-failed { background: rgba(239, 68, 68, 0.1); color: var(--danger); }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><i class="fas fa-hospital"></i> Rehoboth Specialist</div>
        <div class="nav-links">
            <span style="font-size: 0.9rem; border-right: 1px solid #334155; padding-right: 1.5rem;">Patient: <strong><?php echo $_SESSION['full_name'] ?: $_SESSION['username']; ?></strong></span>
            <a href="index.php">Dashboard</a>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-section">
            <h1>Patient Portal: <?php echo explode(' ', $_SESSION['full_name'])[0]; ?></h1>
            <p>Welcome to your personal medical billing portal. Access your history and pay clinical fees.</p>
        </div>

        <div class="payment-box">
            <h2>Select Service</h2>
            <p>Please choose a department and specific service to view the associated fee.</p>
            <form action="checkout.php" method="POST" id="paymentForm">
                <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                <div class="form-grid">
                    <div class="field-group">
                        <label>Department / Category</label>
                        <select id="categorySelect" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Service / Procedure</label>
                        <select name="service_id" id="serviceSelect" required disabled>
                            <option value="">Choose department first</option>
                        </select>
                    </div>
                </div>
                
                <div id="amountPreview" style="display: none; margin-bottom: 2rem;">
                    <label>Amount to Pay (NGN)</label>
                    <div class="amount-display" id="amountVal">₦0.00</div>
                </div>

                <button type="submit" class="pay-btn" id="payBtn" disabled>Initialize Secure Payment</button>
            </form>
        </div>

        <div class="transaction-section">
            <h3>Your Payment History</h3>
            <div class="table-container">
                <?php if(empty($transactions)): ?>
                    <div style="padding: 3rem; text-align: center; color: #94a3b8;">No payment history found.</div>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Service / Item</th>
                                <th>Reference</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($transactions as $tx): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo $tx['service_name'] ?: 'Custom Bill'; ?></strong>
                                    </td>
                                    <td><code><?php echo $tx['reference']; ?></code></td>
                                    <td>₦<?php echo number_format($tx['amount'], 2); ?></td>
                                    <td>
                                        <span class="status status-<?php echo $tx['status']; ?>">
                                            <?php echo ucfirst($tx['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M j, Y H:i', strtotime($tx['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        const services = <?php echo json_encode($all_services); ?>;
        const categorySelect = document.getElementById('categorySelect');
        const serviceSelect = document.getElementById('serviceSelect');
        const amountPreview = document.getElementById('amountPreview');
        const amountVal = document.getElementById('amountVal');
        const payBtn = document.getElementById('payBtn');

        categorySelect.addEventListener('change', function() {
            const catId = this.value;
            serviceSelect.innerHTML = '<option value="">Select Service</option>';
            
            if (catId) {
                const filtered = services.filter(s => s.category_id == catId);
                filtered.forEach(s => {
                    serviceSelect.innerHTML += `<option value="${s.id}" data-amount="${s.amount}">${s.name}</option>`;
                });
                serviceSelect.disabled = false;
            } else {
                serviceSelect.disabled = true;
                amountPreview.style.display = 'none';
                payBtn.disabled = true;
            }
        });

        serviceSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (this.value) {
                const amount = parseFloat(selectedOption.getAttribute('data-amount'));
                amountVal.innerText = '₦' + amount.toLocaleString(undefined, {minimumFractionDigits: 2});
                amountPreview.style.display = 'block';
                payBtn.disabled = false;
            } else {
                amountPreview.style.display = 'none';
                payBtn.disabled = true;
            }
        });
    </script>
</body>
</html>
