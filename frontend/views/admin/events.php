<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isAdmin = isset($isAdmin) ? (bool) $isAdmin : ((($_SESSION['role'] ?? '') === 'admin'));
$logoutPath = $logoutPath ?? ($isAdmin ? '../logout.php' : 'logout.php');
$assetPath = $assetPath ?? '../../assets/css/dashboard.css';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Events</title>
    <link rel="stylesheet" href="<?php echo htmlspecialchars($assetPath); ?>">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="<?php echo $isAdmin ? 'users.php' : 'profile.php'; ?>">
                <?php echo $isAdmin ? 'EventHub Admin' : 'EventHub'; ?>
            </a>
            <?php if ($isAdmin): ?>
                <nav class="nav-links">
                    <a class="nav-link" href="users.php">Users</a>
                    <a class="nav-link active" href="events.php">Events</a>
                </nav>
            <?php else: ?>
                <nav class="nav-links">
                    <a class="nav-link" href="profile.php">Profile</a>
                    <a class="nav-link active" href="events.php">Events</a>
                    <a class="nav-link" href="events_registered.php">My Events</a>
                </nav>
            <?php endif; ?>
            <div class="nav-actions">
                <a class="btn" href="<?php echo htmlspecialchars($logoutPath); ?>">Log out</a>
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
            return 'events.php?' . http_build_query($params);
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
            <form class="filters" method="GET" action="events.php">
                <div class="filter-group">
                    <label for="q">Search</label>
                    <input
                        type="text"
                        id="q"
                        name="q"
                        placeholder="Title or location"
                        value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>">
                </div>

                <div class="filter-group">
                    <label for="category">Category</label>
                    <input
                        type="text"
                        id="category"
                        name="category"
                        placeholder="Category"
                        value="<?php echo htmlspecialchars($_GET['category'] ?? ''); ?>">
                </div>

                <div class="filter-group">
                    <label for="paid">Paid</label>
                    <select id="paid" name="paid">
                        <option value="">All</option>
                        <option value="1" <?php echo (($_GET['paid'] ?? '') === '1') ? 'selected' : ''; ?>>Paid</option>
                        <option value="0" <?php echo (($_GET['paid'] ?? '') === '0') ? 'selected' : ''; ?>>Free</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label for="date_from">Date from</label>
                    <input
                        type="date"
                        id="date_from"
                        name="date_from"
                        value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>">
                </div>

                <div class="filter-group">
                    <label for="date_to">Date to</label>
                    <input
                        type="date"
                        id="date_to"
                        name="date_to"
                        value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>">
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-primary">Apply</button>
                    <a class="btn-outline" href="events.php">Reset</a>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Events</h2>
                <span class="muted">Total events: <?php echo isset($events) ? count($events) : 0; ?></span>
            </div>
            <?php if ($isAdmin): ?>
                <div class="card-actions">
                    <a class="btn-primary" href="event_create.php">Create event</a>
                </div>
            <?php endif; ?>
            <?php if (empty($events)): ?>
                <div class="empty-state">
                    <h3>No events yet</h3>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>
                                    <span>Title</span>
                                    <span class="sort-controls">
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('title', 'ASC')); ?>">▲</a>
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('title', 'DESC')); ?>">▼</a>
                                        <?php $order = $sortIndicator('title', 'ASC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                        <?php $order = $sortIndicator('title', 'DESC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    </span>
                                </th>
                                <th>
                                    <span>Category</span>
                                    <span class="sort-controls">
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('category', 'ASC')); ?>">▲</a>
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('category', 'DESC')); ?>">▼</a>
                                        <?php $order = $sortIndicator('category', 'ASC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                        <?php $order = $sortIndicator('category', 'DESC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    </span>
                                </th>
                                <th>
                                    <span>Date</span>
                                    <span class="sort-controls">
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('event_date', 'ASC')); ?>">▲</a>
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('event_date', 'DESC')); ?>">▼</a>
                                        <?php $order = $sortIndicator('event_date', 'ASC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                        <?php $order = $sortIndicator('event_date', 'DESC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    </span>
                                </th>
                                <th>
                                    <span>Time</span>
                                    <span class="sort-controls">
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('event_time', 'ASC')); ?>">▲</a>
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('event_time', 'DESC')); ?>">▼</a>
                                        <?php $order = $sortIndicator('event_time', 'ASC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                        <?php $order = $sortIndicator('event_time', 'DESC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    </span>
                                </th>
                                <th>Location</th>
                                <th>Tickets</th>
                                <th>
                                    <span>Price</span>
                                    <span class="sort-controls">
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('price', 'ASC')); ?>">▲</a>
                                        <a class="sort-arrow" href="<?php echo htmlspecialchars($buildSortLink('price', 'DESC')); ?>">▼</a>
                                        <?php $order = $sortIndicator('price', 'ASC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                        <?php $order = $sortIndicator('price', 'DESC'); ?>
                                        <?php if ($order !== ''): ?><span class="sort-order"><?php echo $order; ?></span><?php endif; ?>
                                    </span>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $event): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars((string) $event->id); ?></td>
                                    <td>
                                        <a class="link" href="event_details.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">
                                            <?php echo htmlspecialchars($event->title); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($event->category); ?></td>
                                    <td><?php echo htmlspecialchars($event->event_date); ?></td>
                                    <td><?php echo htmlspecialchars($event->event_time); ?></td>
                                    <td><?php echo htmlspecialchars($event->location); ?></td>
                                    <td>
                                        <?php echo htmlspecialchars((string) $event->available_tickets); ?>
                                        /
                                        <?php echo htmlspecialchars((string) $event->total_tickets); ?>
                                    </td>
                                    <td>
                                        <?php echo $event->is_paid ? '$' . number_format($event->price, 2) : 'Free'; ?>
                                    </td>
                                    <td>
                                        <div class="inline-actions">
                                            <a class="btn-outline" href="event_details.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">View</a>
                                            <?php if ($isAdmin): ?>
                                                <a class="btn-secondary" href="event_edit.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">Edit</a>
                                                <form class="inline-form" method="POST" action="event_delete.php" onsubmit="return confirm('Delete this event?');">
                                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $event->id); ?>">
                                                    <button type="submit" class="btn-danger">Delete</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</body>

</html>