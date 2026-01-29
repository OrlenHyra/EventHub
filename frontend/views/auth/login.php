<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - EventHub</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <h1>EventHub</h1>
            <p>Sign in to your account</p>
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

        <form method="POST" action="login.php">
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    maxlength="255"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    autocomplete="email"
                    autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                    maxlength="255"
                    autocomplete="current-password">
            </div>

            <div class="form-options">
                <label class="checkbox">
                    <input type="checkbox" name="remember" <?php echo isset($_POST['remember']) ? 'checked' : ''; ?>>
                    Remember me
                </label>
                <a class="forgot-link" href="forgot_password.php">Forgot password?</a>
            </div>

            <button type="submit" class="submit-btn">Sign In</button>
        </form>

        <div class="login-link">
            <p>Don't have an account? <a href="register.php">Create one</a></p>
            <p style="margin-top: 10px;">Need to verify? <a href="verify.php">Verify email</a></p>
        </div>
    </div>
</body>

</html>