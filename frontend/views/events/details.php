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
    <title>Event Details - EventHub</title>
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

        <?php if (!$event): ?>
            <section class="card">
                <div class="empty-state">
                    <h3>Event not found</h3>
                </div>
            </section>
        <?php else: ?>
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
                </div>

                <?php if (!empty($event->description)): ?>
                    <div class="detail-description">
                        <?php echo nl2br(htmlspecialchars($event->description)); ?>
                    </div>
                <?php endif; ?>

                <div class="card-actions">
                    <?php
                    $hasActiveTicket = !empty($ticket) && $ticket->status === 'paid';
                    $isJoined = isset($participant) && $participant && $participant->status === 'joined';
                    ?>
                    <?php if ($hasActiveTicket && $isJoined): ?>
                        <form method="POST" action="event_leave.php" style="margin: 0; display: inline;">
                            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars((string) $event->id); ?>">
                            <button type="submit" class="btn-danger">Leave Event</button>
                        </form>
                    <?php elseif ($hasActiveTicket): ?>
                        <span class="muted">You are registered.</span>
                    <?php elseif (!$canJoin): ?>
                        <span class="muted">No tickets available.</span>
                    <?php elseif ((int) $event->is_paid === 1): ?>
                        <a class="btn-primary" href="event_payment.php?id=<?php echo htmlspecialchars((string) $event->id); ?>">Pay & Join</a>
                    <?php else: ?>
                        <form method="POST" action="event_join.php">
                            <input type="hidden" name="event_id" value="<?php echo htmlspecialchars((string) $event->id); ?>">
                            <button type="submit" class="btn-primary">Join for free</button>
                        </form>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>
    </div>
</body>

</html>