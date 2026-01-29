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
    <title>Admin - Users</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="users.php">EventHub Admin</a>
            <nav class="nav-links">
                <a class="nav-link active" href="users.php">Users</a>
                <a class="nav-link" href="events.php">Events</a>
            </nav>
            <div class="nav-actions">
                <a class="btn" href="../logout.php">Log out</a>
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

        <?php
        $currentSorts = $_GET['sort'] ?? [];
        $currentDirs = $_GET['direction'] ?? [];
        if (!is_array($currentSorts)) {
            $currentSorts = $currentSorts !== '' ? [$currentSorts] : [];
        }
        if (!is_array($currentDirs)) {
            $currentDirs = $currentDirs !== '' ? [$currentDirs] : [];
        }
        $maxSorts = 2;

        $buildSortLink = function (string $field, string $direction) use ($currentSorts, $currentDirs, $maxSorts) {
            $sorts = $currentSorts;
            $dirs = $currentDirs;

            $index = array_search($field, $sorts, true);
            if ($index !== false) {
                $dirs[$index] = $direction;
            } else {
                if (count($sorts) >= $maxSorts) {
                    array_shift($sorts);
                    array_shift($dirs);
                }
                $sorts[] = $field;
                $dirs[] = $direction;
            }

            $params = $_GET;
            $params['sort'] = $sorts;
            $params['direction'] = $dirs;
            return 'users.php?' . http_build_query($params);
        };

        $sortIndicator = function (string $field, string $direction) use ($currentSorts, $currentDirs) {
            $index = array_search($field, $currentSorts, true);
            if ($index === false) {
                return '';
            }
            $current = strtoupper($currentDirs[$index] ?? 'DESC');
            if ($current !== $direction) {
                return '';
            }
            return (string) ($index + 1);
        };
        ?>

        <section class="card filter-card">
            <form class="filters" method="GET" action="users.php">
                <div class="filter-group">
                    <label for="q">Search</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        placeholder="Name or email"
                        value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                </div>

                <div class="filter-group">
                    <label for="role">Role</label>
                    <select id="role" name="role">
                        <option value="">All</option>
                        <option value="user" <?php echo (($_GET['role'] ?? '') === 'user') ? 'selected' : ''; ?>>User</option>
                        <option value="admin" <?php echo (($_GET['role'] ?? '') === 'admin') ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="verified">Verified</label>
                    <select id="verified" name="verified">
                        <option value="">All</option>
                        <option value="1" <?php echo (($_GET['verified'] ?? '') === '1') ? 'selected' : ''; ?>>Yes</option>
                        <option value="0" <?php echo (($_GET['verified'] ?? '') === '0') ? 'selected' : ''; ?>>No</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="created_from">Created from</label>
                    <input
                        type="date"
                        id="created_from"
                        name="created_from"
                        value="<?php echo htmlspecialchars($_GET['created_from'] ?? ''); ?>">
                </div>

                <div class="filter-group">
                    <label for="created_to">Created to</label>
                    <input
                        type="date"
                        id="created_to"
                        name="created_to"
                        value="<?php echo htmlspecialchars($_GET['created_to'] ?? ''); ?>">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-primary">Apply</button>
                    <a class="btn-outline" href="users.php">Reset</a>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Users</h2>
                <span class="muted">Total users: <?php echo count($users); ?></span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>
                                <span>Name</span>
                                <span class="sort-controls">
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('NAME', 'ASC')); ?>">▲</a>
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('NAME', 'DESC')); ?>">▼</a>
                                    <?php $order = $sortIndicator('NAME', 'ASC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    <?php $order = $sortIndicator('NAME', 'DESC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                </span>
                            </th>
                            <th>
                                <span>Email</span>
                                <span class="sort-controls">
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('email', 'ASC')); ?>">▲</a>
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('email', 'DESC')); ?>">▼</a>
                                    <?php $order = $sortIndicator('email', 'ASC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    <?php $order = $sortIndicator('email', 'DESC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                </span>
                            </th>
                            <th>
                                <span>Role</span>
                                <span class="sort-controls">
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('role', 'ASC')); ?>">▲</a>
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('role', 'DESC')); ?>">▼</a>
                                    <?php $order = $sortIndicator('role', 'ASC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    <?php $order = $sortIndicator('role', 'DESC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                </span>
                            </th>
                            <th>
                                <span>Verified</span>
                                <span class="sort-controls">
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('is_verified', 'ASC')); ?>">▲</a>
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('is_verified', 'DESC')); ?>">▼</a>
                                    <?php $order = $sortIndicator('is_verified', 'ASC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    <?php $order = $sortIndicator('is_verified', 'DESC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                </span>
                            </th>
                            <th>
                                <span>Created</span>
                                <span class="sort-controls">
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('created_at', 'ASC')); ?>">▲</a>
                                    <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('created_at', 'DESC')); ?>">▼</a>
                                    <?php $order = $sortIndicator('created_at', 'ASC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    <?php $order = $sortIndicator('created_at', 'DESC'); ?>
                                    <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                </span>
                            </th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                            <tr>
                                <td colspan="7" class="empty">No users found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($users as $user): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars((string) $user->id); ?></td>
                                    <td><?php echo htmlspecialchars($user->name ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($user->email); ?></td>
                                    <td class="role">
                                        <?php echo htmlspecialchars($user->role); ?>
                                    </td>
                                    <td>
                                        <?php echo (int) $user->is_verified === 1 ? 'Yes' : 'No'; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($user->created_at ?? ''); ?></td>
                                    <td>
                                        <?php if ($user->role === 'admin'): ?>
                                            <span class="locked">Locked</span>
                                        <?php else: ?>
                                            <form class="inline-form" method="POST" action="update_user_role.php">
                                                <input type="hidden" name="user_id" value="<?php echo htmlspecialchars((string) $user->id); ?>">
                                                <input type="hidden" name="role" value="admin">
                                                <button type="submit" class="btn-secondary">Make admin</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</body>

</html>