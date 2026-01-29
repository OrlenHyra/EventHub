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
    <title>My Events - EventHub</title>
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="profile.php">EventHub</a>
            <nav class="nav-links">
                <a class="nav-link" href="profile.php">Profile</a>
                <a class="nav-link" href="events.php">Events</a>
                <a class="nav-link active" href="events_registered.php">My Events</a>
            </nav>
            <div class="nav-actions">
                <a class="btn" href="logout.php">Log out</a>
            </div>
        </div>
    </div>

    <div class="page">

        <section class="card">
            <div class="card-header">
                <h2>Upcoming</h2>
                <span class="muted">Total: <?php echo count($upcoming ?? []); ?></span>
            </div>
            <?php if (empty($upcoming)): ?>
                <div class="empty-state">
                    <h3>No upcoming events</h3>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Ticket</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($upcoming as $event): ?>
                                <tr>
                                    <td>
                                        <a class="link" href="event_details.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">
                                            <?php echo htmlspecialchars($event->title); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($event->event_date); ?></td>
                                    <td><?php echo htmlspecialchars($event->event_time); ?></td>
                                    <td><?php echo htmlspecialchars($event->location); ?></td>
                                    <td><?php echo $event->is_paid ? '$' . number_format($event->price, 2) : 'Free'; ?></td>
                                    <td>
                                        <form method="POST" action="event_leave.php" style="display: inline;">
                                            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars((string) $event->id); ?>">
                                            <button type="submit" class="btn-danger" style="font-size: 12px; padding: 4px 8px;">Leave</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Past</h2>
                <span class="muted">Total: <?php echo count($past ?? []); ?></span>
            </div>
            <?php if (empty($past)): ?>
                <div class="empty-state">
                    <h3>No past events</h3>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Location</th>
                                <th>Ticket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($past as $event): ?>
                                <tr>
                                    <td>
                                        <a class="link" href="event_details.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">
                                            <?php echo htmlspecialchars($event->title); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($event->event_date); ?></td>
                                    <td><?php echo htmlspecialchars($event->event_time); ?></td>
                                    <td><?php echo htmlspecialchars($event->location); ?></td>
                                    <td><?php echo $event->is_paid ? '$' . number_format($event->price, 2) : 'Free'; ?></td>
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