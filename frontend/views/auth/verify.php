<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$mode = $_SESSION['verification_mode'] ?? ($_GET['mode'] ?? 'register');
$mode = in_array($mode, ['register', 'reset'], true) ? $mode : 'register';
$isReset = $mode === 'reset';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isReset ? 'Verify Reset Code' : 'Verify Email'; ?> - EventHub</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <h1>EventHub</h1>
            <p><?php echo $isReset ? 'Verify reset code' : 'Verify your email'; ?></p>
        </div>

        <?php if (isset($_SESSION['flash'])): ?>
            <div class="flash-messages">
                <?php if (isset($_SESSION['flash']['error'])): ?>
                    <div class="flash-message error">
                        <?php
                        echo htmlspecialchars($_SESSION['flash']['error']);
                        unset($_SESSION['flash']['error']);
                        ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['flash']['success'])): ?>
                    <div class="flash-message success">
                        <?php
                        echo htmlspecialchars($_SESSION['flash']['success']);
                        unset($_SESSION['flash']['success']);
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div style="text-align: center; margin-bottom: 25px; color: #666;">
            <?php if ($isReset && isset($_SESSION['pending_reset_email'])): ?>
                <p>We've sent a 6-digit reset code to:</p>
                <p style="font-weight: 600; color: #667eea; margin-top: 5px;">
                    <?php echo htmlspecialchars($_SESSION['pending_reset_email']); ?>
                </p>
            <?php elseif (!$isReset && isset($_SESSION['pending_verification_email'])): ?>
                <p>We've sent a 6-digit verification code to:</p>
                <p style="font-weight: 600; color: #667eea; margin-top: 5px;">
                    <?php echo htmlspecialchars($_SESSION['pending_verification_email']); ?>
                </p>
            <?php else: ?>
                <p><?php echo $isReset
                        ? 'Please enter the 6-digit reset code sent to your email.'
                        : 'Please enter the 6-digit verification code sent to your email.'; ?></p>
            <?php endif; ?>
        </div>

        <form method="POST" action="verify.php<?php echo $isReset ? '?mode=reset' : ''; ?>">
            <?php if ($isReset && !isset($_SESSION['pending_reset_email'])): ?>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                        autocomplete="email">
                </div>
            <?php endif; ?>
            <div class="form-group">
                <label for="code"><?php echo $isReset ? 'Reset Code' : 'Verification Code'; ?></label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    placeholder="Enter 6-digit code"
                    required
                    maxlength="6"
                    pattern="[0-9]{6}"
                    style="text-align: center; font-size: 24px; letter-spacing: 8px; font-weight: 600;"
                    autocomplete="off"
                    autofocus>
                <div class="password-requirements">
                    o <?php echo $isReset
                            ? 'Enter the 6-digit code from your email'
                            : 'Enter the 6-digit verification code from your email'; ?>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                <?php echo $isReset ? 'Verify Code' : 'Verify Email'; ?>
            </button>
        </form>

        <div class="login-link">
            <?php if ($isReset): ?>
                <p>Didn't receive the code? <a href="forgot_password.php">Resend</a></p>
                <p style="margin-top: 10px;">Back to <a href="login.php">Sign in</a></p>
            <?php else: ?>
                <p>Didn't receive the code? <a href="register.php">Try registering again</a></p>
                <p style="margin-top: 10px;">Already verified? <a href="login.php">Sign in</a></p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 6);
        });
    </script>
</body>

</html>