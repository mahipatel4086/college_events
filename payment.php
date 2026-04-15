<?php
$pageTitle = 'Payment';
require_once 'includes/header.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$registrationId = filter_input(INPUT_GET, 'registration_id', FILTER_VALIDATE_INT);
if (!$registrationId) {
    header('Location: index.php');
    exit;
}

// Fetch registration with event details, ensure it belongs to current student
$stmt = $pdo->prepare("
    SELECT r.id AS registration_id, r.student_id, r.event_id,
           e.title, e.fee, e.event_date, e.location
    FROM registrations r
    JOIN events e ON r.event_id = e.id
    WHERE r.id = ? AND r.student_id = ?
");
$stmt->execute([$registrationId, $_SESSION['student_id']]);
$registration = $stmt->fetch();

if (!$registration) {
    header('Location: index.php');
    exit;
}

// Check if already paid
$stmt = $pdo->prepare("SELECT id FROM payments WHERE registration_id = ?");
$stmt->execute([$registrationId]);
if ($stmt->fetch()) {
    header('Location: receipt.php?registration_id=' . $registrationId);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid form submission.';
    } else {
        $cardName   = trim($_POST['card_name'] ?? '');
        $cardNumber = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
        $expiry     = trim($_POST['expiry'] ?? '');
        $cvv        = trim($_POST['cvv'] ?? '');
        $method     = $_POST['payment_method'] ?? 'card';

        if (empty($cardName) || empty($cardNumber) || empty($expiry) || empty($cvv)) {
            $error = 'Please fill in all payment fields.';
        } elseif (!preg_match('/^\d{13,19}$/', $cardNumber)) {
            $error = 'Please enter a valid card number.';
        } elseif (!preg_match('/^\d{2}\/\d{2}$/', $expiry)) {
            $error = 'Please enter expiry in MM/YY format.';
        } elseif (!preg_match('/^\d{3,4}$/', $cvv)) {
            $error = 'Please enter a valid CVV.';
        } else {
            // Simulate payment processing
            $transactionId = 'TXN-' . strtoupper(bin2hex(random_bytes(8)));

            $stmt = $pdo->prepare("INSERT INTO payments (registration_id, amount, payment_method, transaction_id) VALUES (?, ?, ?, ?)");
            $stmt->execute([$registrationId, $registration['fee'], $method, $transactionId]);

            header('Location: receipt.php?registration_id=' . $registrationId);
            exit;
        }
    }
}

$csrfToken = generateCsrfToken();
?>

<div class="container">
    <div class="form-container" style="max-width:550px;">
        <h2>💳 Simulated Payment</h2>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="alert alert-info">
            This is a <strong>simulated payment</strong>. No real charges will be made. Enter any test card details.
        </div>

        <div class="card" style="box-shadow:none; padding:1rem; background:#f9fafb; margin-bottom:1.5rem;">
            <strong><?= htmlspecialchars($registration['title']) ?></strong><br>
            <span class="meta">📅 <?= htmlspecialchars(date('M d, Y', strtotime($registration['event_date']))) ?></span><br>
            <strong style="font-size:1.2rem; color:#1e3a5f;">Amount: $<?= number_format($registration['fee'], 2) ?></strong>
        </div>

        <form method="POST" action="payment.php?registration_id=<?= (int)$registrationId ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
            <input type="hidden" name="payment_method" value="card">

            <div class="form-group">
                <label for="card_name">Name on Card</label>
                <input type="text" id="card_name" name="card_name" placeholder="John Doe" required
                       value="<?= htmlspecialchars($_POST['card_name'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label for="card_number">Card Number</label>
                <input type="text" id="card_number" name="card_number" placeholder="4111 1111 1111 1111" required maxlength="19"
                       value="<?= htmlspecialchars($_POST['card_number'] ?? '') ?>">
            </div>

            <div style="display:flex; gap:1rem;">
                <div class="form-group" style="flex:1;">
                    <label for="expiry">Expiry (MM/YY)</label>
                    <input type="text" id="expiry" name="expiry" placeholder="12/28" required maxlength="5"
                           value="<?= htmlspecialchars($_POST['expiry'] ?? '') ?>">
                </div>
                <div class="form-group" style="flex:1;">
                    <label for="cvv">CVV</label>
                    <input type="text" id="cvv" name="cvv" placeholder="123" required maxlength="4"
                           value="<?= htmlspecialchars($_POST['cvv'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-success" style="width:100%;">
                Pay $<?= number_format($registration['fee'], 2) ?>
            </button>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
