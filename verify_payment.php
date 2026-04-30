<?php
require_once 'includes/db.php';
require_once 'includes/security.php';

if (!isset($_GET['reference'])) {
    header("Location: index.php");
    exit();
}

$reference = sanitize($_GET['reference']);

// Check if transaction exists
$stmt = $pdo->prepare("SELECT * FROM transactions WHERE reference = ?");
$stmt->execute([$reference]);
$transaction = $stmt->fetch();

if (!$transaction) {
    die("Invalid transaction reference.");
}

// Verify transaction with Paystack
$url = "https://api.paystack.co/transaction/verify/" . rawurlencode($reference);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    "Authorization: Bearer " . PAYSTACK_SECRET_KEY,
    "Cache-Control: no-cache",
));

$result = curl_exec($ch);
if (curl_errno($ch)) {
    log_activity($pdo, $transaction['user_id'], "Verify CURL Error", curl_error($ch));
    die("CURL Error: " . curl_error($ch));
}
curl_close($ch);

$response = json_decode($result, true);

if ($response && isset($response['status']) && $response['status'] && $response['data']['status'] === 'success') {
    // Update transaction status
    $stmt = $pdo->prepare("UPDATE transactions SET status = 'success' WHERE reference = ?");
    $stmt->execute([$reference]);

    // Log the success
    log_activity($pdo, $transaction['user_id'], "Payment Success", "Reference: $reference, Amount: " . ($response['data']['amount'] / 100));
    
    $_SESSION['msg'] = "Payment successful!";
    $_SESSION['msg_type'] = "success";
} else {
    // Update transaction status to failed
    $stmt = $pdo->prepare("UPDATE transactions SET status = 'failed' WHERE reference = ?");
    $stmt->execute([$reference]);

    $error_detail = $response['message'] ?? 'Transaction verification failed';
    log_activity($pdo, $transaction['user_id'], "Payment Failed", "Reference: $reference, Reason: " . $error_detail);

    $_SESSION['msg'] = "Payment verification failed: " . $error_detail;
    $_SESSION['msg_type'] = "danger";
}

header("Location: index.php");
exit();
?>
