<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$paypal = require __DIR__ . '/../../../backend/config/paypal.php';
$paypalClientId = $paypal['client_id'] ?? '';
$currency = $paypal['currency'] ?? 'USD';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay for Event - EventHub</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="profile.php">EventHub</a>
            <nav class="nav-links">
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link active" href="events.php">Events</a>
                <a class="nav-link" href="events_registered.php">My Events</a>
            </nav>
            <div class="nav-actions">
                <a class="btn" href="logout.php">Log out</a>
            </div>
        </div>
    </div>

    <div class="page">

        <section class="card">
            <div class="card-header">
                <h2><?php echo htmlspecialchars($event->title ?? ''); ?></h2>
                <span class="muted"><?php echo $event ? '$' . number_format((float) $event->price, 2) : ''; ?></span>
            </div>

            <?php if ($paypalClientId === '' || $paypalClientId === 'PASTE_YOUR_PAYPAL_SANDBOX_CLIENT_ID'): ?>
                <p class="muted">
                    PayPal Sandbox client ID is not set. Update `backend/config/paypal.php` to enable checkout.
                </p>
            <?php else: ?>
                <div id="paypal-button-container"></div>
            <?php endif; ?>

            <div class="form-actions" style="margin-top: 16px;">
                <a class="btn-outline" href="event_details.php?id=<?php echo htmlspecialchars((string) ($event->id ?? 0)); ?>">Back</a>
            </div>
        </section>
    </div>

    <?php if ($paypalClientId !== '' && $paypalClientId !== 'PASTE_YOUR_PAYPAL_SANDBOX_CLIENT_ID' && $event): ?>
        <script src="https://www.paypal.com/sdk/js?client-id=<?php echo htmlspecialchars($paypalClientId); ?>&currency=<?php echo htmlspecialchars($currency); ?>"></script>
        <script>
            paypal.Buttons({
                createOrder: (data, actions) => actions.order.create({
                    purchase_units: [{
                        amount: {
                            value: "<?php echo htmlspecialchars(number_format((float) $event->price, 2, '.', '')); ?>"
                        }
                    }]
                }),
                onApprove: (data, actions) => actions.order.capture().then(() => {
                    return fetch("event_payment.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            orderID: data.orderID,
                            event_id: "<?php echo htmlspecialchars((string) $event->id); ?>"
                        })
                    }).then(() => {
                        window.location = "event_details.php?id=<?php echo htmlspecialchars((string) $event->id); ?>";
                    });
                })
            }).render('#paypal-button-container');
        </script>
    <?php endif; ?>
</body>

</html>