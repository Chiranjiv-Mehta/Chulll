<?php
session_start();

// Get campaigns from session or define defaults
if (!isset($_SESSION['campaigns'])) {
    $_SESSION['campaigns'] = [
        ['id' => 1, 'title' => 'Clean Water Initiative', 'goal' => 50000, 'raised' => 35420],
        ['id' => 2, 'title' => 'Healthy Food Program', 'goal' => 40000, 'raised' => 28750],
        ['id' => 3, 'title' => 'Medical Aid & Care', 'goal' => 75000, 'raised' => 52300],
    ];
}

$campaigns = $_SESSION['campaigns'];
$selectedCampaignId = isset($_GET['campaign']) ? (int) $_GET['campaign'] : 0;
$paymentProcessed = false;
$errors = [];
$success = false;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $donorName = trim($_POST['donor_name'] ?? '');
    $donorEmail = trim($_POST['donor_email'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $campaignId = (int) ($_POST['campaign_id'] ?? 0);
    $paymentMethod = $_POST['payment_method'] ?? '';
    $message = trim($_POST['message'] ?? '');

    // Validation
    if (empty($donorName))
        $errors[] = 'Please enter your full name.';
    if (empty($donorEmail) || !filter_var($donorEmail, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Please enter a valid email address.';
    if ($amount < 5)
        $errors[] = 'Minimum donation amount is $5.';
    if ($campaignId < 1 || $campaignId > count($campaigns))
        $errors[] = 'Please select a valid campaign.';
    if (empty($paymentMethod))
        $errors[] = 'Please select a payment method.';

    if (empty($errors)) {
        // Simulate payment processing
        $transactionId = 'TXN-' . strtoupper(substr(md5(uniqid()), 0, 10));

        // Update campaign raised amount in session
        foreach ($_SESSION['campaigns'] as &$c) {
            if ($c['id'] === $campaignId) {
                $c['raised'] += $amount;
                break;
            }
        }
        unset($c);

        // Store donation record
        $_SESSION['last_donation'] = [
            'transaction_id' => $transactionId,
            'donor_name' => $donorName,
            'donor_email' => $donorEmail,
            'amount' => $amount,
            'campaign_id' => $campaignId,
            'payment_method' => $paymentMethod,
            'message' => $message,
            'date' => date('Y-m-d H:i:s')
        ];

        $success = true;
        $paymentProcessed = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Make a donation to HopeReach Foundation. Support clean water, healthy food, and medical aid programs worldwide.">
    <title>Donate — HopeReach Foundation</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/donate.css">
</head>

<body>

    <?php include 'includes/header.php'; ?>

    <section class="donate-page">
        <div class="container">
            <?php if ($success && $paymentProcessed):
                $donation = $_SESSION['last_donation'];
                $campaignTitle = '';
                foreach ($campaigns as $c) {
                    if ($c['id'] === $donation['campaign_id']) {
                        $campaignTitle = $c['title'];
                        break;
                    }
                }
                ?>
                <!-- Success State -->
                <div class="donate-success" id="donation-success">
                    <div class="donate-success__icon">
                        <svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="var(--color-primary)"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                    </div>
                    <h1 class="donate-success__title">Thank You for Your <span class="text-highlight">Generosity!</span>
                    </h1>
                    <p class="donate-success__text">Your donation of
                        <strong>$<?php echo number_format($donation['amount'], 2); ?></strong> to
                        <strong><?php echo htmlspecialchars($campaignTitle); ?></strong> has been successfully processed.
                    </p>

                    <div class="donate-success__receipt">
                        <h3>Donation Receipt</h3>
                        <div class="donate-success__detail">
                            <span>Transaction ID</span>
                            <strong><?php echo $donation['transaction_id']; ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Donor Name</span>
                            <strong><?php echo htmlspecialchars($donation['donor_name']); ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Email</span>
                            <strong><?php echo htmlspecialchars($donation['donor_email']); ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Amount</span>
                            <strong>$<?php echo number_format($donation['amount'], 2); ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Campaign</span>
                            <strong><?php echo htmlspecialchars($campaignTitle); ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Payment Method</span>
                            <strong><?php echo ucfirst(str_replace('_', ' ', $donation['payment_method'])); ?></strong>
                        </div>
                        <div class="donate-success__detail">
                            <span>Date</span>
                            <strong><?php echo date('F j, Y g:i A', strtotime($donation['date'])); ?></strong>
                        </div>
                        <?php if (!empty($donation['message'])): ?>
                            <div class="donate-success__detail">
                                <span>Message</span>
                                <strong>"<?php echo htmlspecialchars($donation['message']); ?>"</strong>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="donate-success__actions">
                        <a href="donate.php" class="btn btn--primary" id="donate-again-btn">Donate Again</a>
                        <a href="index.php" class="btn btn--outline" id="back-home-btn">Back to Home</a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Donation Form -->
                <div class="donate-form-wrapper">
                    <div class="donate-form__header">
                        <span class="section-tag">Make a Difference</span>
                        <h1 class="section-title">Your <span class="text-highlight">Donation</span> Matters</h1>
                        <p class="section-subtitle">Every dollar you donate goes directly to helping communities in need.
                            Choose a campaign and make your impact today.</p>
                    </div>

                    <?php if (!empty($errors)): ?>
                        <div class="donate-form__errors" id="form-errors">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="15" y1="9" x2="9" y2="15"></line>
                                <line x1="9" y1="9" x2="15" y2="15"></line>
                            </svg>
                            <div>
                                <?php foreach ($errors as $error): ?>
                                    <p><?php echo htmlspecialchars($error); ?></p>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="donate.php" class="donate-form" id="donation-form">
                        <div class="donate-form__grid">
                            <!-- Left Column - Form Fields -->
                            <div class="donate-form__fields">
                                <!-- Step 1: Select Campaign -->
                                <div class="donate-form__section">
                                    <h3 class="donate-form__section-title">
                                        <span class="donate-form__step">1</span>
                                        Choose a Campaign
                                    </h3>
                                    <div class="donate-form__campaign-cards">
                                        <?php foreach ($campaigns as $campaign):
                                            $isSelected = $selectedCampaignId === $campaign['id'];
                                            ?>
                                            <label
                                                class="donate-form__campaign-card <?php echo $isSelected ? 'donate-form__campaign-card--selected' : ''; ?>"
                                                id="campaign-option-<?php echo $campaign['id']; ?>">
                                                <input type="radio" name="campaign_id" value="<?php echo $campaign['id']; ?>"
                                                    <?php echo $isSelected ? 'checked' : ''; ?> required>
                                                <div class="donate-form__campaign-card-inner">
                                                    <div class="donate-form__campaign-icon">
                                                        <?php if ($campaign['id'] === 1): ?>
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2">
                                                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"></path>
                                                            </svg>
                                                        <?php elseif ($campaign['id'] === 2): ?>
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2">
                                                                <path
                                                                    d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                                                </path>
                                                            </svg>
                                                        <?php else: ?>
                                                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                                stroke="currentColor" stroke-width="2">
                                                                <circle cx="12" cy="12" r="10"></circle>
                                                                <line x1="12" y1="8" x2="12" y2="16"></line>
                                                                <line x1="8" y1="12" x2="16" y2="12"></line>
                                                            </svg>
                                                        <?php endif; ?>
                                                    </div>
                                                    <span
                                                        class="donate-form__campaign-name"><?php echo htmlspecialchars($campaign['title']); ?></span>
                                                    <span
                                                        class="donate-form__campaign-progress">$<?php echo number_format($campaign['raised']); ?>
                                                        / $<?php echo number_format($campaign['goal']); ?></span>
                                                </div>
                                                <div class="donate-form__campaign-check">
                                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <polyline points="20 6 9 17 4 12"></polyline>
                                                    </svg>
                                                </div>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>

                                <!-- Step 2: Donation Amount -->
                                <div class="donate-form__section">
                                    <h3 class="donate-form__section-title">
                                        <span class="donate-form__step">2</span>
                                        Select Amount
                                    </h3>
                                    <div class="donate-form__amounts">
                                        <button type="button" class="donate-form__amount-btn" data-amount="25"
                                            id="amount-25">$25</button>
                                        <button type="button" class="donate-form__amount-btn" data-amount="50"
                                            id="amount-50">$50</button>
                                        <button type="button"
                                            class="donate-form__amount-btn donate-form__amount-btn--popular"
                                            data-amount="100" id="amount-100">
                                            $100
                                            <span class="donate-form__popular-tag">Popular</span>
                                        </button>
                                        <button type="button" class="donate-form__amount-btn" data-amount="250"
                                            id="amount-250">$250</button>
                                        <button type="button" class="donate-form__amount-btn" data-amount="500"
                                            id="amount-500">$500</button>
                                        <button type="button" class="donate-form__amount-btn" data-amount="1000"
                                            id="amount-1000">$1,000</button>
                                    </div>
                                    <div class="donate-form__custom-amount">
                                        <label for="amount" class="donate-form__label">Or enter a custom amount</label>
                                        <div class="donate-form__input-wrapper donate-form__input-wrapper--currency">
                                            <span class="donate-form__currency">$</span>
                                            <input type="number" name="amount" id="amount" class="donate-form__input"
                                                placeholder="Enter amount" min="5" step="0.01" required>
                                        </div>
                                        <span class="donate-form__hint">Minimum donation: $5.00</span>
                                    </div>
                                </div>

                                <!-- Step 3: Personal Info -->
                                <div class="donate-form__section">
                                    <h3 class="donate-form__section-title">
                                        <span class="donate-form__step">3</span>
                                        Your Information
                                    </h3>
                                    <div class="donate-form__row">
                                        <div class="donate-form__field">
                                            <label for="donor_name" class="donate-form__label">Full Name</label>
                                            <input type="text" name="donor_name" id="donor_name" class="donate-form__input"
                                                placeholder="John Doe" required
                                                value="<?php echo htmlspecialchars($_POST['donor_name'] ?? ''); ?>">
                                        </div>
                                        <div class="donate-form__field">
                                            <label for="donor_email" class="donate-form__label">Email Address</label>
                                            <input type="email" name="donor_email" id="donor_email"
                                                class="donate-form__input" placeholder="john@example.com" required
                                                value="<?php echo htmlspecialchars($_POST['donor_email'] ?? ''); ?>">
                                        </div>
                                    </div>
                                    <div class="donate-form__field">
                                        <label for="message" class="donate-form__label">Personal Message <span
                                                class="donate-form__optional">(Optional)</span></label>
                                        <textarea name="message" id="message"
                                            class="donate-form__input donate-form__textarea"
                                            placeholder="Share a word of encouragement..."
                                            rows="3"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                                    </div>
                                </div>

                                <!-- Step 4: Payment Method -->
                                <div class="donate-form__section">
                                    <h3 class="donate-form__section-title">
                                        <span class="donate-form__step">4</span>
                                        Payment Method
                                    </h3>
                                    <div class="donate-form__payment-methods">
                                        <label class="donate-form__payment-method" id="payment-credit-card">
                                            <input type="radio" name="payment_method" value="credit_card" required>
                                            <div class="donate-form__payment-method-inner">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                                    <line x1="1" y1="10" x2="23" y2="10"></line>
                                                </svg>
                                                <span>Credit Card</span>
                                            </div>
                                        </label>
                                        <label class="donate-form__payment-method" id="payment-paypal">
                                            <input type="radio" name="payment_method" value="paypal">
                                            <div class="donate-form__payment-method-inner">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M7 11l5-5 5 5M7 17l5-5 5 5" />
                                                </svg>
                                                <span>PayPal</span>
                                            </div>
                                        </label>
                                        <label class="donate-form__payment-method" id="payment-bank-transfer">
                                            <input type="radio" name="payment_method" value="bank_transfer">
                                            <div class="donate-form__payment-method-inner">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <line x1="12" y1="1" x2="12" y2="23"></line>
                                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                                </svg>
                                                <span>Bank Transfer</span>
                                            </div>
                                        </label>
                                    </div>
                                    <p class="donate-form__hint donate-form__hint--secure">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                        </svg>
                                        This is a demo. No real payment is processed. All transactions are simulated.
                                    </p>
                                </div>
                            </div>

                            <!-- Right Column - Summary -->
                            <div class="donate-form__summary-wrapper">
                                <div class="donate-form__summary" id="donation-summary">
                                    <h3 class="donate-form__summary-title">Donation Summary</h3>
                                    <div class="donate-form__summary-campaign" id="summary-campaign">
                                        <span class="donate-form__summary-label">Campaign</span>
                                        <span class="donate-form__summary-value" id="summary-campaign-name">Select a
                                            campaign</span>
                                    </div>
                                    <div class="donate-form__summary-amount" id="summary-amount-section">
                                        <span class="donate-form__summary-label">Donation Amount</span>
                                        <span class="donate-form__summary-value donate-form__summary-value--large"
                                            id="summary-amount">$0.00</span>
                                    </div>
                                    <div class="donate-form__summary-divider"></div>
                                    <div class="donate-form__summary-total">
                                        <span>Total</span>
                                        <span id="summary-total">$0.00</span>
                                    </div>
                                    <button type="submit" class="btn btn--primary btn--lg btn--block"
                                        id="submit-donation-btn">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z">
                                            </path>
                                        </svg>
                                        Complete Donation
                                    </button>
                                    <p class="donate-form__summary-note">
                                        By donating, you agree to our terms and privacy policy.
                                        A receipt will be sent to your email.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/donate.js"></script>
</body>

</html>