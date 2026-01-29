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
    <title>User Profile - EventHub</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="profile.php">EventHub</a>
            <nav class="nav-links">
                <a class="nav-link active" href="profile.php">Profile</a>
                <a class="nav-link" href="events.php">Events</a>
                <a class="nav-link" href="events_registered.php">My Events</a>
            </nav>
            <div class="nav-actions">
                <a class="btn" href="logout.php">Log out</a>
            </div>
        </div>
    </div>

    <div class="page">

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

        <section class="card profile-card">
            <?php
            $userEmail = is_object($user) ? (string) ($user->email ?? '') : '';
            $userName = is_object($user) ? (string) ($user->name ?? '') : '';
            $userInitial = $userEmail !== '' ? strtoupper(substr($userEmail, 0, 1)) : '?';
            $profileImage = is_object($user) ? ($user->profile_image ?? '') : '';
            ?>
            <div class="profile-header">
                <div class="avatar">
                    <?php if (!empty($profileImage)): ?>
                        <img src="<?php echo htmlspecialchars('../' . $profileImage); ?>" alt="Profile image">
                    <?php else: ?>
                        <span><?php echo htmlspecialchars($userInitial); ?></span>
                    <?php endif; ?>
                </div>
                <div>
                    <h2><?php echo htmlspecialchars($userName); ?></h2>
                    <p class="muted"><?php echo htmlspecialchars($userEmail); ?></p>
                </div>
            </div>

            <form class="form-grid" method="POST" action="profile.php" enctype="multipart/form-data">
                <div class="form-group full">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Your name"
                        maxlength="100"
                        pattern="[A-Za-z\s]{0,100}"
                        title="Name can only contain letters and spaces"
                        value="<?php echo htmlspecialchars($userName); ?>">
                </div>

                <div class="form-group full">
                    <label for="profile_image">Profile Image</label>
                    <input
                        type="file"
                        id="profile_image"
                        name="profile_image"
                        accept="image/png,image/jpeg,image/gif"
                        class="file-input">
                    <div class="muted" style="margin-top: 6px;">JPG, PNG, or GIF up to 2MB.</div>
                    <div id="file-error" style="color: var(--error); margin-top: 4px; display: none;"></div>
                </div>

                <?php if (!empty($profileImage)): ?>
                    <div class="form-group full">
                        <label class="checkbox">
                            <input type="checkbox" name="remove_image" value="1">
                            Remove current profile image
                        </label>
                    </div>
                <?php endif; ?>

                <div class="form-actions full">
                    <button type="submit" class="btn-primary">Update Profile</button>
                </div>
            </form>
        </section>
    </div>

    <script>
        const form = document.querySelector('form');
        const fileInput = document.getElementById('profile_image');
        const fileError = document.getElementById('file-error');
        const maxFileSize = 2 * 1024 * 1024;

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > maxFileSize) {
                    fileError.textContent = 'File size must be less than 2MB';
                    fileError.style.display = 'block';
                    fileInput.setCustomValidity('File size must be less than 2MB');
                } else {
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        fileError.textContent = 'Only JPG, PNG, and GIF images are allowed';
                        fileError.style.display = 'block';
                        fileInput.setCustomValidity('Only JPG, PNG, and GIF images are allowed');
                    } else {
                        fileError.style.display = 'none';
                        fileInput.setCustomValidity('');
                    }
                }
            } else {
                fileError.style.display = 'none';
                fileInput.setCustomValidity('');
            }
        });

        form.addEventListener('submit', function(e) {
            const file = fileInput.files[0];
            if (file) {
                if (file.size > maxFileSize) {
                    e.preventDefault();
                    fileError.textContent = 'File size must be less than 2MB';
                    fileError.style.display = 'block';
                    fileInput.reportValidity();
                    return false;
                }
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    fileError.textContent = 'Only JPG, PNG, and GIF images are allowed';
                    fileError.style.display = 'block';
                    fileInput.reportValidity();
                    return false;
                }
            }
        });
    </script>
</body>

</html>