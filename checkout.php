<?php
require_once 'includes/db.php';
require_once 'includes/security.php';

check_auth();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        die("Security validation failed.");
    }

    $service_id = (int) $_POST['service_id'];

    // Fetch service details from DB to get the correct amount
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id = ?");
    $stmt->execute([$service_id]);
    $service = $stmt->fetch();

    if (!$service) {
        die("Invalid service selected.");
    }

    $amount = (float) $service['amount'];
    $email = $_SESSION['email'] ?? 'patient@rehoboth.com'; // Fallback if email not in session

    // In Paystack, amount is in kobo (NGN * 100)
    $amount_kobo = $amount * 100;
    $reference = bin2hex(random_bytes(10));

    // Save pending transaction with service_id
    $stmt = $pdo->prepare("INSERT INTO transactions (user_id, service_id, reference, amount, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->execute([$_SESSION['user_id'], $service_id, $reference, $amount]);

    log_activity($pdo, $_SESSION['user_id'], "Payment Initiated", "Reference: $reference, Amount: $amount");

    $url = "https://api.paystack.co/transaction/initialize";
    $fields = [
        'email' => $email,
        'amount' => $amount_kobo,
        'reference' => $reference,
        'callback_url' => BASE_URL . "/verify_payment.php"
    ];
    $fields_string = http_build_query($fields);

    // Open connection
    $ch = curl_init();

    // Set the url, number of POST vars, POST data
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Authorization: Bearer sk_test_0f5250fad4657fffea14ad4d8f127f3c5d71c8f1",
        "Cache-Control: no-cache",
    ));

    // So that curl_exec returns the contents of the cURL; rather than echoing it
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    // Execute post
    $result = curl_exec($ch);
    $response = json_decode($result, true);

    if ($response && $response['status']) {
        header("Location: " . $response['data']['authorization_url']);
        exit();
    } else {
        die("Payment initialization failed: " . ($response['message'] ?? 'Unknown error'));
    }
} else {
    header("Location: index.php");
    exit();
}
?>