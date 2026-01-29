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
    <title>Register - EventHub</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>

<body>
    <div class="container">
        <div class="logo">
            <h1>EventHub</h1>
            <p>Create your account</p>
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

        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="name">Full Name (Optional)</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your full name"
                    maxlength="100"
                    pattern="[A-Za-z\s]{0,100}"
                    title="Name can only contain letters and spaces"
                    value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="email">Email Address *</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                    maxlength="255"
                    autocomplete="email"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Create a password"
                    required
                    minlength="6"
                    maxlength="255"
                    autocomplete="new-password">
                <div class="password-requirements">
                    Password must be at least 6 characters long
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                    minlength="6"
                    maxlength="255"
                    autocomplete="new-password">
            </div>

            <button type="submit" class="submit-btn">Create Account</button>
        </form>

        <script>
            const form = document.querySelector('form');
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('confirm_password');

            function validatePasswordMatch() {
                if (confirmPassword.value && password.value !== confirmPassword.value) {
                    confirmPassword.setCustomValidity('Passwords do not match');
                } else {
                    confirmPassword.setCustomValidity('');
                }
            }

            password.addEventListener('input', validatePasswordMatch);
            confirmPassword.addEventListener('input', validatePasswordMatch);

            form.addEventListener('submit', function(e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    confirmPassword.setCustomValidity('Passwords do not match');
                    confirmPassword.reportValidity();
                }
            });
        </script>

        <div class="login-link">
            <p>Already have an account? <a href="login.php">Sign in</a></p>
        </div>
    </div>
</body>

</html>