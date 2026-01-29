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
    <title>Admin - Event Details</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>
    <div class="topbar">
        <div class="topbar-inner">
            <a class="nav-brand" href="users.php">EventHub Admin</a>
            <nav class="nav-links">
                <a class="nav-link" href="users.php">Users</a>
                <a class="nav-link active" href="events.php">Events</a>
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

        <section class="card">
            <div class="card-header">
                <h2><?php echo htmlspecialchars($event->title); ?></h2>
                <span class="muted"><?php echo htmlspecialchars($event->category); ?></span>
            </div>
            <div class="detail-grid">
                <div>
                    <div class="detail-label">Date</div>
                    <div class="detail-value"><?php echo htmlspecialchars($event->event_date); ?></div>
                </div>
                <div>
                    <div class="detail-label">Time</div>
                    <div class="detail-value"><?php echo htmlspecialchars($event->event_time); ?></div>
                </div>
                <div>
                    <div class="detail-label">Location</div>
                    <div class="detail-value"><?php echo htmlspecialchars($event->location); ?></div>
                </div>
                <div>
                    <div class="detail-label">Tickets</div>
                    <div class="detail-value">
                        <?php echo htmlspecialchars((string) $event->available_tickets); ?>
                        /
                        <?php echo htmlspecialchars((string) $event->total_tickets); ?>
                    </div>
                </div>
                <div>
                    <div class="detail-label">Price</div>
                    <div class="detail-value"><?php echo $event->is_paid ? '$' . number_format($event->price, 2) : 'Free'; ?></div>
                </div>
                <div>
                    <div class="detail-label">Created by</div>
                    <div class="detail-value"><?php echo htmlspecialchars($creatorEmail ?? ''); ?></div>
                </div>
            </div>

            <?php if (!empty($event->description)): ?>
                <div class="detail-description">
                    <?php echo nl2br(htmlspecialchars($event->description)); ?>
                </div>
            <?php endif; ?>

            <div class="card-actions">
                <a class="btn-secondary" href="event_edit.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">Edit</a>
                <form class="inline-form" method="POST" action="event_delete.php" onsubmit="return confirm('Delete this event?');">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $event->id); ?>">
                    <button type="submit" class="btn-danger" style="margin-left: 10px">Delete</button>
                </form>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2>Registrations</h2>
                <span class="muted">Total: <?php echo count($participantsWithEmails ?? []); ?></span>
            </div>
            <?php if (empty($participantsWithEmails)): ?>
                <div class="empty-state">
                    <h3>No registrations yet</h3>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Joined at</th>
                                <th>Left at</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($participantsWithEmails ?? [] as $item): ?>
                                <?php $participant = $item['participant']; ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($item['email'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($participant->status); ?></td>
                                    <td><?php echo htmlspecialchars($participant->joined_at ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($participant->left_at ?? ''); ?></td>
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